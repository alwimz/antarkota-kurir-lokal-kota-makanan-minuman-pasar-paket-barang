import '../../core/api_client.dart';
import '../../domain/models/order_models.dart';

class ChatRepository {
  ChatRepository(this._api);

  final ApiClient _api;

  Future<List<OrderMessageModel>> fetchMessages(int orderId) async {
    final res = await _api.getJson('/api/v1/orders/$orderId/messages');
    final list = res['data'] as List? ?? [];
    return list
        .whereType<Map<String, dynamic>>()
        .map(OrderMessageModel.fromJson)
        .toList();
  }

  Future<OrderMessageModel> sendMessage(int orderId, String message) async {
    final res = await _api.postJson(
      '/api/v1/orders/$orderId/messages',
      body: {'message': message.trim()},
    );
    return OrderMessageModel.fromJson(
      res['data'] as Map<String, dynamic>? ?? {},
    );
  }
}
