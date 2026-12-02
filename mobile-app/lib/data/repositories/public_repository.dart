import '../../core/api_client.dart';
import '../../domain/models/order_models.dart';
import '../../domain/models/zone_models.dart';

class PublicRepository {
  PublicRepository(this._api);

  final ApiClient _api;

  Future<List<ZoneModel>> fetchZones({String? search}) async {
    final res = await _api.getJson(
      '/api/v1/zones',
      query: search != null && search.trim().isNotEmpty
          ? {'search': search.trim()}
          : null,
    );
    final list = res['data'] as List? ?? [];
    return list
        .whereType<Map<String, dynamic>>()
        .map(ZoneModel.fromJson)
        .toList();
  }

  Future<List<PromoCodeModel>> fetchActivePromos() async {
    final res = await _api.getJson('/api/v1/promos/active');
    final list = res['data'] as List? ?? [];
    return list
        .whereType<Map<String, dynamic>>()
        .map(PromoCodeModel.fromJson)
        .toList();
  }

  Future<PublicSettingsModel> fetchPublicSettings() async {
    final res = await _api.getJson('/api/v1/settings/public');
    final data = res['data'] as Map<String, dynamic>? ?? {};
    return PublicSettingsModel.fromJson(data);
  }

  Future<OrderQuoteModel> quoteOrder({
    required String serviceType,
    required int originZoneId,
    required int destinationZoneId,
    double weightKg = 1.0,
    int estimatedItemCostIdr = 0,
    String? promoCode,
  }) async {
    final res = await _api.postJson(
      '/api/v1/orders/quote',
      body: {
        'service_type': serviceType,
        'origin_zone_id': originZoneId,
        'destination_zone_id': destinationZoneId,
        'estimated_weight_kg': weightKg,
        'estimated_item_cost_idr': estimatedItemCostIdr,
        if (promoCode != null && promoCode.trim().isNotEmpty)
          'promo_code': promoCode.trim().toUpperCase(),
      },
    );
    final data = res['data'] as Map<String, dynamic>? ?? {};
    return OrderQuoteModel.fromJson(data);
  }

  Future<OrderModel> trackResi(String resi) async {
    final clean = resi.trim().toUpperCase();
    final res = await _api.getJson('/api/v1/track/$clean');
    final data = res['data'] as Map<String, dynamic>? ?? {};
    return OrderModel.fromJson(data);
  }
}
