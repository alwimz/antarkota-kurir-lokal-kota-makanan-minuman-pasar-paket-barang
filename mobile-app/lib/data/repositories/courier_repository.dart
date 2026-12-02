import '../../core/api_client.dart';
import '../../core/image_picker_service.dart';
import '../../domain/models/json_helpers.dart';
import '../../domain/models/order_models.dart';
import '../../domain/models/wallet_models.dart';

class CourierRepository {
  CourierRepository(this._api);

  final ApiClient _api;

  Future<bool> setAvailability(bool isOnline) async {
    final res = await _api.patchJson(
      '/api/v1/courier/availability',
      body: {'is_online': isOnline},
    );
    final data = res['data'] as Map<String, dynamic>? ?? {};
    return parseBool(data['is_online'], isOnline);
  }

  Future<List<OrderModel>> fetchPool({
    String? serviceType,
    int? zoneId,
  }) async {
    final query = <String, String>{};
    if (serviceType != null && serviceType.isNotEmpty) {
      query['service_type'] = serviceType;
    }
    if (zoneId != null) {
      query['zone_id'] = zoneId.toString();
    }
    final res = await _api.getJson('/api/v1/courier/pool', query: query);
    final list = res['data'] as List? ?? [];
    return list
        .whereType<Map<String, dynamic>>()
        .map(OrderModel.fromJson)
        .toList();
  }

  Future<List<OrderModel>> fetchOrders({String statusGroup = 'active'}) async {
    final res = await _api.getJson(
      '/api/v1/courier/orders',
      query: {'status_group': statusGroup},
    );
    final list = res['data'] as List? ?? [];
    return list
        .whereType<Map<String, dynamic>>()
        .map(OrderModel.fromJson)
        .toList();
  }

  Future<OrderModel> takeOrder(int orderId) async {
    final res = await _api.postJson('/api/v1/courier/orders/$orderId/take');
    return OrderModel.fromJson(res['data'] as Map<String, dynamic>? ?? {});
  }

  Future<OrderModel> markPickup(
    int orderId, {
    PickedImageFile? photo,
    String? note,
  }) async {
    if (photo != null) {
      final res = await _api.postMultipart(
        '/api/v1/courier/orders/$orderId/pickup',
        fields: {
          if (note != null && note.trim().isNotEmpty) 'note': note.trim(),
        },
        fileField: 'proof_photo',
        fileBytes: photo.bytes,
        fileName: photo.fileName,
        mimeType: photo.mimeType,
      );
      return OrderModel.fromJson(res['data'] as Map<String, dynamic>? ?? {});
    }

    final res = await _api.postJson(
      '/api/v1/courier/orders/$orderId/pickup',
      body: {
        if (note != null && note.trim().isNotEmpty) 'note': note.trim(),
      },
    );
    return OrderModel.fromJson(res['data'] as Map<String, dynamic>? ?? {});
  }

  Future<OrderModel> markInTransit(int orderId, {String? note}) async {
    final res = await _api.postJson(
      '/api/v1/courier/orders/$orderId/transit',
      body: {
        if (note != null && note.trim().isNotEmpty) 'note': note.trim(),
      },
    );
    return OrderModel.fromJson(res['data'] as Map<String, dynamic>? ?? {});
  }

  Future<OrderModel> completeOrder(
    int orderId, {
    required String handoverPin,
    PickedImageFile? deliveryPhoto,
  }) async {
    if (deliveryPhoto != null) {
      final res = await _api.postMultipart(
        '/api/v1/courier/orders/$orderId/complete',
        fields: {'handover_pin': handoverPin.trim()},
        fileField: 'delivery_proof_photo',
        fileBytes: deliveryPhoto.bytes,
        fileName: deliveryPhoto.fileName,
        mimeType: deliveryPhoto.mimeType,
      );
      return OrderModel.fromJson(res['data'] as Map<String, dynamic>? ?? {});
    }

    final res = await _api.postJson(
      '/api/v1/courier/orders/$orderId/complete',
      body: {'handover_pin': handoverPin.trim()},
    );
    return OrderModel.fromJson(res['data'] as Map<String, dynamic>? ?? {});
  }

  Future<CourierWalletSummaryModel> fetchWallet() async {
    final res = await _api.getJson('/api/v1/courier/wallet');
    return CourierWalletSummaryModel.fromJson(
      res['data'] as Map<String, dynamic>? ?? {},
    );
  }

  Future<void> submitTopup({
    required int amountIdr,
    required String bankSender,
    required PickedImageFile proofImage,
  }) async {
    await _api.postMultipart(
      '/api/v1/courier/wallet/topup',
      fields: {
        'amount_idr': amountIdr.toString(),
        'bank_sender': bankSender.trim(),
      },
      fileField: 'proof_image',
      fileBytes: proofImage.bytes,
      fileName: proofImage.fileName,
      mimeType: proofImage.mimeType,
    );
  }

  Future<void> submitWithdraw({
    required int amountIdr,
    required String bankName,
    required String accountNumber,
    required String accountHolder,
  }) async {
    await _api.postJson(
      '/api/v1/courier/wallet/withdraw',
      body: {
        'amount_idr': amountIdr,
        'bank_name': bankName.trim(),
        'account_number': accountNumber.trim(),
        'account_holder': accountHolder.trim(),
      },
    );
  }
}
