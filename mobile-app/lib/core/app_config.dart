import 'package:flutter/foundation.dart';

class AppConfig {
  AppConfig._();

  static const String appName = 'AntarKota';
  static const String tagline = 'Makanan • Minuman • Pasar • Paket • Barang';

  static const String _definedApiBaseUrl =
      String.fromEnvironment('API_BASE_URL');

  static const bool enableDemoAuth =
      bool.fromEnvironment('ENABLE_DEMO_AUTH');

  static String? _overrideBaseUrl;

  static String? _initialWebApiBaseUrl;
  static bool _webBaseUrlCaptured = false;

  /// Captures the initial `api_base_url` query parameter on Flutter Web once
  /// before `MaterialApp` initializes routing and rewrites the browser URL.
  static String? ensureInitialized() {
    if (!kIsWeb) return null;
    if (!_webBaseUrlCaptured) {
      _webBaseUrlCaptured = true;
      _initialWebApiBaseUrl = extractApiBaseUrlFromUri(Uri.base);
    }
    return _initialWebApiBaseUrl;
  }

  /// Extracts `api_base_url` from either top-level query parameters or a
  /// hash-fragment route query (e.g. `/#/?api_base_url=...`).
  @visibleForTesting
  static String? extractApiBaseUrlFromUri(Uri uri) {
    final direct = uri.queryParameters['api_base_url']?.trim();
    if (direct != null && direct.isNotEmpty) {
      return direct;
    }
    final frag = uri.fragment;
    final qIndex = frag.indexOf('?');
    if (qIndex != -1) {
      final fragQuery = Uri.tryParse(frag.substring(qIndex));
      final fromFrag = fragQuery?.queryParameters['api_base_url']?.trim();
      if (fromFrag != null && fromFrag.isNotEmpty) {
        return fromFrag;
      }
    }
    return null;
  }

  static void setBaseUrlOverride(String? url) {
    _overrideBaseUrl = url?.trim();
  }

  static String get apiBaseUrl {
    final override = _overrideBaseUrl;
    if (override != null && override.isNotEmpty) {
      return _normalizeAndValidate(override);
    }

    final defined = _definedApiBaseUrl.trim();
    if (defined.isNotEmpty) {
      return _normalizeAndValidate(defined);
    }

    if (kIsWeb) {
      final initialUrl = ensureInitialized();
      if (initialUrl != null && initialUrl.isNotEmpty) {
        return _normalizeAndValidate(initialUrl);
      }
      final queryUrl = extractApiBaseUrlFromUri(Uri.base);
      if (queryUrl != null && queryUrl.isNotEmpty) {
        _initialWebApiBaseUrl = queryUrl;
        return _normalizeAndValidate(queryUrl);
      }
      return Uri.base.origin;
    }

    if (defaultTargetPlatform == TargetPlatform.android) {
      return 'http://10.0.2.2:8000';
    }

    return 'https://api.antarkota.id';
  }

  static String _normalizeAndValidate(String raw) {
    final cleaned = raw.endsWith('/') ? raw.substring(0, raw.length - 1) : raw;
    final uri = Uri.tryParse(cleaned);
    if (uri == null || !uri.hasScheme || uri.host.isEmpty) {
      throw StateError('Konfigurasi API_BASE_URL tidak valid.');
    }
    if (uri.scheme == 'http' && !_isLocalHost(uri.host)) {
      throw StateError('Koneksi HTTP hanya diizinkan untuk host lokal/LAN.');
    }
    if (uri.scheme != 'http' && uri.scheme != 'https') {
      throw StateError('Skema API_BASE_URL harus http atau https.');
    }
    return cleaned;
  }

  static bool _isLocalHost(String host) {
    final lower = host.toLowerCase();
    return lower == '127.0.0.1' ||
        lower == 'localhost' ||
        lower == '10.0.2.2' ||
        lower == '::1' ||
        lower.startsWith('192.168.') ||
        lower.startsWith('10.');
  }

  static String? resolveMediaUrl(String? url) {
    if (url == null || url.trim().isEmpty) return null;
    final trimmed = url.trim();
    final base = Uri.parse(apiBaseUrl);
    if (trimmed.startsWith('/')) {
      return '${base.scheme}://${base.authority}$trimmed';
    }
    final parsed = Uri.tryParse(trimmed);
    if (parsed == null) return trimmed;
    if (_isLocalHost(parsed.host) && _isLocalHost(base.host)) {
      return parsed
          .replace(scheme: base.scheme, host: base.host, port: base.port)
          .toString();
    }
    return trimmed;
  }
}
