import '../../core/api_client.dart';
import '../../domain/models/json_helpers.dart';
import '../../domain/models/order_models.dart';
import '../../domain/models/zone_models.dart';

class CustomerOrderListResult {
  const CustomerOrderListResult({
    required this.orders,
    required this.monthlyOrders,
    required this.total,
  });

  final List<OrderModel> orders;
  final int monthlyOrders;
  final int total;
}

class CustomerRepository {
  CustomerRepository(this._api);

  final ApiClient _api;

  Future<List<CustomerAddressModel>> fetchAddresses() async {
    final res = await _api.getJson('/api/v1/customer/addresses');
    final list = res['data'] as List? ?? [];
    return list
        .whereType<Map<String, dynamic>>()
        .map(CustomerAddressModel.fromJson)
        .toList();
  }

  Future<CustomerAddressModel> createAddress({
    required int zoneId,
    required String label,
    required String recipientName,
    required String recipientPhone,
    required String fullAddress,
    String? notes,
    bool isDefault = false,
  }) async {
    final res = await _api.postJson(
      '/api/v1/customer/addresses',
      body: {
        'zone_id': zoneId,
        'label': label.trim(),
        'recipient_name': recipientName.trim(),
        'recipient_phone': recipientPhone.trim(),
        'full_address': fullAddress.trim(),
        if (notes != null && notes.trim().isNotEmpty) 'notes': notes.trim(),
        'is_default': isDefault,
      },
    );
    return CustomerAddressModel.fromJson(
      res['data'] as Map<String, dynamic>? ?? {},
    );
  }

  Future<CustomerAddressModel> updateAddress(
    int addressId, {
    required int zoneId,
    required String label,
    required String recipientName,
    required String recipientPhone,
    required String fullAddress,
    String? notes,
    bool isDefault = false,
  }) async {
    final res = await _api.putJson(
      '/api/v1/customer/addresses/$addressId',
      body: {
        'zone_id': zoneId,
        'label': label.trim(),
        'recipient_name': recipientName.trim(),
        'recipient_phone': recipientPhone.trim(),
        'full_address': fullAddress.trim(),
        if (notes != null && notes.trim().isNotEmpty) 'notes': notes.trim(),
        'is_default': isDefault,
      },
    );
    return CustomerAddressModel.fromJson(
      res['data'] as Map<String, dynamic>? ?? {},
    );
  }

  Future<void> deleteAddress(int addressId) async {
    await _api.deleteJson('/api/v1/customer/addresses/$addressId');
  }

  Future<CustomerOrderListResult> fetchOrders({
    String? statusGroup,
    String? serviceType,
    String? search,
  }) async {
    final query = <String, String>{};
    if (statusGroup != null && statusGroup.isNotEmpty) {
      query['status_group'] = statusGroup;
    }
    if (serviceType != null && serviceType.isNotEmpty) {
      query['service_type'] = serviceType;
    }
    if (search != null && search.trim().isNotEmpty) {
      query['search'] = search.trim();
    }

    final res = await _api.getJson('/api/v1/customer/orders', query: query);
    final list = res['data'] as List? ?? [];
    final meta = res['meta'] as Map<String, dynamic>? ?? {};

    return CustomerOrderListResult(
      orders: list
          .whereType<Map<String, dynamic>>()
          .map(OrderModel.fromJson)
          .toList(),
      monthlyOrders: parseInt(meta['monthly_orders']),
      total: parseInt(meta['total'], list.length),
    );
  }

  Future<OrderModel> fetchOrderDetail(int orderId) async {
    final res = await _api.getJson('/api/v1/customer/orders/$orderId');
    return OrderModel.fromJson(res['data'] as Map<String, dynamic>? ?? {});
  }

  Future<OrderModel> createOrder({
    required String idempotencyKey,
    required String serviceType,
    required String paymentMethod,
    required int originZoneId,
    required int destinationZoneId,
    required String pickupAddress,
    required String pickupContactName,
    required String pickupContactPhone,
    required String dropoffAddress,
    required String recipientName,
    required String recipientPhone,
    String? merchantName,
    String? packageDescription,
    bool isFragile = false,
    double estimatedWeightKg = 1.0,
    int estimatedItemCostIdr = 0,
    String? promoCode,
    String? customerNotes,
    List<OrderItemModel> items = const [],
  }) async {
    final res = await _api.postJson(
      '/api/v1/customer/orders',
      extraHeaders: {'Idempotency-Key': idempotencyKey},
      body: {
        'service_type': serviceType,
        'payment_method': paymentMethod,
        'origin_zone_id': originZoneId,
        'destination_zone_id': destinationZoneId,
        'pickup_address': pickupAddress.trim(),
        'pickup_contact_name': pickupContactName.trim(),
        'pickup_contact_phone': pickupContactPhone.trim(),
        'dropoff_address': dropoffAddress.trim(),
        'recipient_name': recipientName.trim(),
        'recipient_phone': recipientPhone.trim(),
        if (merchantName != null && merchantName.trim().isNotEmpty)
          'merchant_name': merchantName.trim(),
        if (packageDescription != null && packageDescription.trim().isNotEmpty)
          'package_description': packageDescription.trim(),
        'is_fragile': isFragile,
        'estimated_weight_kg': estimatedWeightKg,
        'estimated_item_cost_idr': estimatedItemCostIdr,
        if (promoCode != null && promoCode.trim().isNotEmpty)
          'promo_code': promoCode.trim().toUpperCase(),
        if (customerNotes != null && customerNotes.trim().isNotEmpty)
          'customer_notes': customerNotes.trim(),
        if (items.isNotEmpty)
          'items': items.map((e) => e.toPayload()).toList(),
      },
    );
    return OrderModel.fromJson(res['data'] as Map<String, dynamic>? ?? {});
  }

  Future<OrderModel> cancelOrder(int orderId, {String? reason}) async {
    final res = await _api.postJson(
      '/api/v1/customer/orders/$orderId/cancel',
      body: {
        if (reason != null && reason.trim().isNotEmpty) 'reason': reason.trim(),
      },
    );
    return OrderModel.fromJson(res['data'] as Map<String, dynamic>? ?? {});
  }

  Future<OrderReviewModel> submitReview(
    int orderId, {
    required int rating,
    String? comment,
  }) async {
    final res = await _api.postJson(
      '/api/v1/customer/orders/$orderId/review',
      body: {
        'rating': rating,
        if (comment != null && comment.trim().isNotEmpty)
          'comment': comment.trim(),
      },
    );
    return OrderReviewModel.fromJson(
      res['data'] as Map<String, dynamic>? ?? {},
    );
  }
}
