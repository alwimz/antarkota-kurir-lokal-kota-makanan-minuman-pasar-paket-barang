import 'json_helpers.dart';

class ZoneModel {
  const ZoneModel({
    required this.id,
    required this.code,
    required this.name,
    this.subdistricts,
    required this.latitude,
    required this.longitude,
    this.baseFareIdr = 6000,
    this.perKmFareIdr = 2500,
  });

  final int id;
  final String code;
  final String name;
  final String? subdistricts;
  final double latitude;
  final double longitude;
  final int baseFareIdr;
  final int perKmFareIdr;

  String get displayLabel =>
      subdistricts != null && subdistricts!.isNotEmpty
          ? '$name ($subdistricts)'
          : name;

  factory ZoneModel.fromJson(Map<String, dynamic> json) {
    return ZoneModel(
      id: parseInt(json['id']),
      code: json['code']?.toString() ?? '',
      name: json['name']?.toString() ?? '',
      subdistricts: json['subdistricts']?.toString(),
      latitude: parseDouble(json['latitude'], -7.97),
      longitude: parseDouble(json['longitude'], 112.63),
      baseFareIdr: parseInt(json['base_fare_idr'], 6000),
      perKmFareIdr: parseInt(json['per_km_fare_idr'], 2500),
    );
  }
}

class CustomerAddressModel {
  const CustomerAddressModel({
    required this.id,
    required this.zoneId,
    required this.label,
    required this.recipientName,
    required this.recipientPhone,
    required this.fullAddress,
    this.notes,
    required this.isDefault,
    this.zoneName,
  });

  final int id;
  final int zoneId;
  final String label;
  final String recipientName;
  final String recipientPhone;
  final String fullAddress;
  final String? notes;
  final bool isDefault;
  final String? zoneName;

  factory CustomerAddressModel.fromJson(Map<String, dynamic> json) {
    final zone = json['zone'] as Map<String, dynamic>?;
    return CustomerAddressModel(
      id: parseInt(json['id']),
      zoneId: parseInt(json['zone_id']),
      label: json['label']?.toString() ?? 'Alamat',
      recipientName: json['recipient_name']?.toString() ?? '',
      recipientPhone: json['recipient_phone']?.toString() ?? '',
      fullAddress: json['full_address']?.toString() ?? '',
      notes: json['notes']?.toString(),
      isDefault: parseBool(json['is_default']),
      zoneName: zone?['name']?.toString(),
    );
  }
}

class PromoCodeModel {
  const PromoCodeModel({
    required this.id,
    required this.code,
    required this.title,
    required this.discountType,
    required this.discountValue,
    this.maxDiscountIdr,
    required this.minOrderIdr,
    this.endsAt,
  });

  final int id;
  final String code;
  final String title;
  final String discountType;
  final int discountValue;
  final int? maxDiscountIdr;
  final int minOrderIdr;
  final String? endsAt;

  factory PromoCodeModel.fromJson(Map<String, dynamic> json) {
    return PromoCodeModel(
      id: parseInt(json['id']),
      code: json['code']?.toString() ?? '',
      title: json['title']?.toString() ?? '',
      discountType: json['discount_type']?.toString() ?? 'flat',
      discountValue: parseInt(json['discount_value']),
      maxDiscountIdr: json['max_discount_idr'] != null
          ? parseInt(json['max_discount_idr'])
          : null,
      minOrderIdr: parseInt(json['min_order_idr']),
      endsAt: json['ends_at']?.toString(),
    );
  }
}

class PublicSettingsModel {
  const PublicSettingsModel({
    required this.cityName,
    required this.jastipFeeIdr,
    required this.extraWeightThresholdKg,
    required this.extraWeightFarePerKgIdr,
    required this.minCourierDepositIdr,
    required this.supportWhatsapp,
  });

  final String cityName;
  final int jastipFeeIdr;
  final double extraWeightThresholdKg;
  final int extraWeightFarePerKgIdr;
  final int minCourierDepositIdr;
  final String supportWhatsapp;

  factory PublicSettingsModel.fromJson(Map<String, dynamic> json) {
    return PublicSettingsModel(
      cityName: json['city_name']?.toString() ?? 'Kota Malang',
      jastipFeeIdr: parseInt(json['jastip_fee_idr'], 3000),
      extraWeightThresholdKg:
          parseDouble(json['extra_weight_threshold_kg'], 5.0),
      extraWeightFarePerKgIdr:
          parseInt(json['extra_weight_fare_per_kg_idr'], 2000),
      minCourierDepositIdr: parseInt(json['min_courier_deposit_idr'], 20000),
      supportWhatsapp: json['support_whatsapp']?.toString() ?? '081234567890',
    );
  }
}
