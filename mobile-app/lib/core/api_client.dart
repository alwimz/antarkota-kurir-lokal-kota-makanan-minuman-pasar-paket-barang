import 'dart:async';
import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:http_parser/http_parser.dart';
import 'app_config.dart';
import 'secure_token_storage.dart';

class ApiException implements Exception {
  ApiException(
    this.message, {
    this.statusCode,
    this.errorCode,
    this.fieldErrors = const {},
  });

  final String message;
  final int? statusCode;
  final String? errorCode;
  final Map<String, List<String>> fieldErrors;

  String? firstFieldError(String field) {
    final list = fieldErrors[field];
    if (list == null || list.isEmpty) return null;
    return list.first;
  }

  @override
  String toString() => message;
}

class ApiClient {
  ApiClient({
    http.Client? client,
    VoidCallback? onUnauthorized,
  })  : _http = client ?? http.Client(),
        _onUnauthorized = onUnauthorized;

  final http.Client _http;
  VoidCallback? _onUnauthorized;

  void setUnauthorizedHandler(VoidCallback? handler) {
    _onUnauthorized = handler;
  }

  Uri _buildUri(String path, [Map<String, String>? query]) {
    final base = AppConfig.apiBaseUrl;
    final cleanPath = path.startsWith('/') ? path : '/$path';
    final uri = Uri.parse('$base$cleanPath');
    if (query == null || query.isEmpty) return uri;
    return uri.replace(
      queryParameters: {
        ...uri.queryParameters,
        ...query,
      },
    );
  }

  Future<Map<String, String>> _headers({
    bool jsonContent = true,
    Map<String, String>? extra,
  }) async {
    final token = await SecureTokenStorage.readToken();
    return {
      'Accept': 'application/json',
      if (jsonContent) 'Content-Type': 'application/json',
      if (token != null && token.isNotEmpty) 'Authorization': 'Bearer $token',
      if (extra != null) ...extra,
    };
  }

  Future<Map<String, dynamic>> getJson(
    String path, {
    Map<String, String>? query,
  }) async {
    return _send(() async {
      final headers = await _headers(jsonContent: false);
      return _http
          .get(_buildUri(path, query), headers: headers)
          .timeout(const Duration(seconds: 20));
    });
  }

  Future<Map<String, dynamic>> postJson(
    String path, {
    Map<String, dynamic>? body,
    Map<String, String>? extraHeaders,
  }) async {
    return _send(() async {
      final headers = await _headers(extra: extraHeaders);
      return _http
          .post(
            _buildUri(path),
            headers: headers,
            body: body != null ? jsonEncode(body) : null,
          )
          .timeout(const Duration(seconds: 20));
    });
  }

  Future<Map<String, dynamic>> putJson(
    String path, {
    Map<String, dynamic>? body,
  }) async {
    return _send(() async {
      final headers = await _headers();
      return _http
          .put(
            _buildUri(path),
            headers: headers,
            body: body != null ? jsonEncode(body) : null,
          )
          .timeout(const Duration(seconds: 20));
    });
  }

  Future<Map<String, dynamic>> patchJson(
    String path, {
    Map<String, dynamic>? body,
  }) async {
    return _send(() async {
      final headers = await _headers();
      return _http
          .patch(
            _buildUri(path),
            headers: headers,
            body: body != null ? jsonEncode(body) : null,
          )
          .timeout(const Duration(seconds: 20));
    });
  }

  Future<Map<String, dynamic>> deleteJson(String path) async {
    return _send(() async {
      final headers = await _headers(jsonContent: false);
      return _http
          .delete(_buildUri(path), headers: headers)
          .timeout(const Duration(seconds: 20));
    });
  }

  Future<Map<String, dynamic>> postMultipart(
    String path, {
    Map<String, String> fields = const {},
    String? fileField,
    Uint8List? fileBytes,
    String? fileName,
    String mimeType = 'image/jpeg',
  }) async {
    try {
      final request = http.MultipartRequest('POST', _buildUri(path));
      final headers = await _headers(jsonContent: false);
      request.headers.addAll(headers);
      request.fields.addAll(fields);

      if (fileField != null && fileBytes != null && fileBytes.isNotEmpty) {
        final parts = mimeType.split('/');
        final mediaType = parts.length == 2
            ? MediaType(parts[0], parts[1])
            : MediaType('image', 'jpeg');
        request.files.add(
          http.MultipartFile.fromBytes(
            fileField,
            fileBytes,
            filename: fileName ?? 'foto_bukti.jpg',
            contentType: mediaType,
          ),
        );
      }

      final streamed =
          await _http.send(request).timeout(const Duration(seconds: 25));
      final response = await http.Response.fromStream(streamed);
      return await _handleResponse(response);
    } on ApiException {
      rethrow;
    } on TimeoutException {
      throw ApiException('Koneksi ke server melebihi batas waktu. Coba lagi.');
    } catch (e) {
      throw ApiException('Gagal mengirim unggahan ke server: $e');
    }
  }

  Future<Map<String, dynamic>> _send(
    Future<http.Response> Function() requestFn,
  ) async {
    try {
      final response = await requestFn();
      return await _handleResponse(response);
    } on ApiException {
      rethrow;
    } on TimeoutException {
      throw ApiException('Koneksi ke server melebihi batas waktu. Coba lagi.');
    } on FormatException {
      throw ApiException('Respons server tidak valid.');
    } catch (e) {
      throw ApiException('Tidak dapat terhubung ke server AntarKota: $e');
    }
  }

  Future<Map<String, dynamic>> _handleResponse(http.Response response) async {
    Map<String, dynamic> decoded = {};
    if (response.body.isNotEmpty) {
      try {
        final raw = jsonDecode(response.body);
        if (raw is Map<String, dynamic>) {
          decoded = raw;
        }
      } catch (_) {
        if (response.statusCode >= 500) {
          throw ApiException(
            'Terjadi kesalahan server (${response.statusCode}).',
            statusCode: response.statusCode,
          );
        }
        throw ApiException(
          'Format respons server tidak dikenali.',
          statusCode: response.statusCode,
        );
      }
    }

    if (response.statusCode >= 200 && response.statusCode < 300) {
      return decoded;
    }

    if (response.statusCode == 401) {
      final existingToken = await SecureTokenStorage.readToken();
      if (existingToken != null && existingToken.isNotEmpty) {
        await SecureTokenStorage.clearToken();
        _onUnauthorized?.call();
      }
    }

    final fieldErrors = <String, List<String>>{};
    final rawErrors = decoded['errors'];
    if (rawErrors is Map) {
      rawErrors.forEach((key, value) {
        if (value is List) {
          fieldErrors[key.toString()] = value.map((e) => e.toString()).toList();
        } else if (value != null) {
          fieldErrors[key.toString()] = [value.toString()];
        }
      });
    }

    var message = decoded['message']?.toString().trim() ?? '';
    if (message.isEmpty && fieldErrors.isNotEmpty) {
      message = fieldErrors.values.first.first;
    }
    if (message.isEmpty) {
      message = 'Permintaan gagal (${response.statusCode}).';
    }

    throw ApiException(
      message,
      statusCode: response.statusCode,
      errorCode: decoded['error_code']?.toString(),
      fieldErrors: fieldErrors,
    );
  }
}
