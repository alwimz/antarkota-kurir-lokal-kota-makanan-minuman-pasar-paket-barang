import '../../core/api_client.dart';
import '../../core/secure_token_storage.dart';
import '../../domain/models/user_models.dart';

class AuthRepository {
  AuthRepository(this._api);

  final ApiClient _api;

  Future<AuthSession> login({
    required String login,
    required String password,
  }) async {
    final res = await _api.postJson(
      '/api/v1/auth/login',
      body: {
        'login': login.trim(),
        'password': password,
        'device_name': 'antarkota-mobile',
      },
    );
    final data = res['data'] as Map<String, dynamic>? ?? {};
    final token = data['token']?.toString() ?? '';
    if (token.isNotEmpty) {
      await SecureTokenStorage.saveToken(token);
    }
    return AuthSession.fromJson(data);
  }

  Future<AuthSession> registerCustomer({
    required String name,
    required String email,
    required String phone,
    required String password,
    required String passwordConfirmation,
  }) async {
    final res = await _api.postJson(
      '/api/v1/auth/register',
      body: {
        'name': name.trim(),
        'email': email.trim(),
        'phone': phone.trim(),
        'password': password,
        'password_confirmation': passwordConfirmation,
      },
    );
    final data = res['data'] as Map<String, dynamic>? ?? {};
    final token = data['token']?.toString() ?? '';
    if (token.isNotEmpty) {
      await SecureTokenStorage.saveToken(token);
    }
    return AuthSession.fromJson(data);
  }

  Future<AuthSession> registerCourier({
    required String name,
    required String email,
    required String phone,
    required String password,
    required String passwordConfirmation,
    required String vehicleType,
    required String vehiclePlate,
    required int homeZoneId,
  }) async {
    final res = await _api.postJson(
      '/api/v1/auth/register-courier',
      body: {
        'name': name.trim(),
        'email': email.trim(),
        'phone': phone.trim(),
        'password': password,
        'password_confirmation': passwordConfirmation,
        'vehicle_type': vehicleType.trim(),
        'vehicle_plate': vehiclePlate.trim().toUpperCase(),
        'home_zone_id': homeZoneId,
      },
    );
    final data = res['data'] as Map<String, dynamic>? ?? {};
    final token = data['token']?.toString() ?? '';
    if (token.isNotEmpty) {
      await SecureTokenStorage.saveToken(token);
    }
    return AuthSession.fromJson(data);
  }

  Future<AuthSession> fetchMe() async {
    final res = await _api.getJson('/api/v1/auth/me');
    final data = res['data'] as Map<String, dynamic>? ?? {};
    return AuthSession.fromJson(data);
  }

  Future<void> logout() async {
    try {
      await _api.postJson('/api/v1/auth/logout');
    } catch (_) {
      // Clear local session even if server unreachable
    } finally {
      await SecureTokenStorage.clearToken();
    }
  }
}
