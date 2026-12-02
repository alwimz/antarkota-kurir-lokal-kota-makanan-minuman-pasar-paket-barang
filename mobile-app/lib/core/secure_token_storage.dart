import 'dart:convert';
import 'package:crypto/crypto.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/services.dart';
import 'package:shared_preferences/shared_preferences.dart';

class SecureTokenStorage {
  SecureTokenStorage._();

  static const MethodChannel _channel =
      MethodChannel('id.antarkota.antarkota_app/secure_storage');
  static const String _tokenKey = 'ak_auth_token_v1';
  static const String _onboardingKey = 'ak_onboarding_seen_v1';

  static String? _memoryToken;

  static Future<void> saveToken(String token) async {
    _memoryToken = token;
    if (!kIsWeb && defaultTargetPlatform == TargetPlatform.android) {
      try {
        await _channel.invokeMethod('write', {'key': _tokenKey, 'value': token});
        return;
      } catch (_) {
        // Fallback to obfuscated local storage if platform channel unavailable
      }
    }

    try {
      final prefs = await SharedPreferences.getInstance()
          .timeout(const Duration(seconds: 2));
      await prefs.setString(_tokenKey, _obfuscate(token));
    } catch (_) {
      // Keep in-memory token active even if storage is restricted
    }
  }

  static Future<String?> readToken() async {
    if (_memoryToken != null && _memoryToken!.isNotEmpty) {
      return _memoryToken;
    }

    if (!kIsWeb && defaultTargetPlatform == TargetPlatform.android) {
      try {
        final nativeToken =
            await _channel.invokeMethod<String>('read', {'key': _tokenKey});
        if (nativeToken != null && nativeToken.isNotEmpty) {
          _memoryToken = nativeToken;
          return nativeToken;
        }
      } catch (_) {
        // Fallback to SharedPreferences
      }
    }

    try {
      final prefs = await SharedPreferences.getInstance()
          .timeout(const Duration(seconds: 2));
      final raw = prefs.getString(_tokenKey);
      if (raw == null || raw.isEmpty) return null;
      final decoded = _deobfuscate(raw);
      _memoryToken = decoded;
      return decoded;
    } catch (_) {
      return null;
    }
  }

  static Future<void> clearToken() async {
    _memoryToken = null;
    if (!kIsWeb && defaultTargetPlatform == TargetPlatform.android) {
      try {
        await _channel.invokeMethod('delete', {'key': _tokenKey});
      } catch (_) {
        // Continue clearing fallback
      }
    }
    try {
      final prefs = await SharedPreferences.getInstance()
          .timeout(const Duration(seconds: 2));
      await prefs.remove(_tokenKey);
    } catch (_) {
      // Ignore storage error on logout
    }
  }

  static Future<bool> hasSeenOnboarding() async {
    try {
      final prefs = await SharedPreferences.getInstance()
          .timeout(const Duration(seconds: 2));
      return prefs.getBool(_onboardingKey) ?? false;
    } catch (_) {
      return false;
    }
  }

  static Future<void> markOnboardingSeen() async {
    try {
      final prefs = await SharedPreferences.getInstance()
          .timeout(const Duration(seconds: 2));
      await prefs.setBool(_onboardingKey, true);
    } catch (_) {
      // Non-critical UI preference
    }
  }

  static String _obfuscate(String plain) {
    final keyBytes = utf8.encode(sha256.convert(utf8.encode('AntarKota::Session')).toString());
    final plainBytes = utf8.encode(plain);
    final out = List<int>.generate(
      plainBytes.length,
      (i) => plainBytes[i] ^ keyBytes[i % keyBytes.length],
    );
    return 'v1:${base64Encode(out)}';
  }

  static String _deobfuscate(String stored) {
    if (!stored.startsWith('v1:')) return stored;
    final raw = base64Decode(stored.substring(3));
    final keyBytes = utf8.encode(sha256.convert(utf8.encode('AntarKota::Session')).toString());
    final out = List<int>.generate(
      raw.length,
      (i) => raw[i] ^ keyBytes[i % keyBytes.length],
    );
    return utf8.decode(out);
  }
}
