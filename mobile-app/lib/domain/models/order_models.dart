import '../../core/app_config.dart';
import 'json_helpers.dart';
import 'zone_models.dart';

class OrderQuoteModel {
  const OrderQuoteModel({
    required this.serviceType,
    required this.serviceLabel,
    required this.originZoneId,
    required this.originZoneName,
    required this.destinationZoneId,
    required this.destinationZoneName,
    required this.distanceKm,
    required this.etaMinutes,
    required this.baseFareIdr,
    required this.distanceFareIdr,
    required this.weightSurchargeIdr,
    required this.jastipFeeIdr,
    required this.subtotalDeliveryIdr,
    required this.discountIdr,
    required this.deliveryFeeTotalIdr,
    required this.estimatedItemCostIdr,
    required this.grandTotalIdr,
    required this.promoValid,
    this.promoCode,
    this.promoMessage,
  });

  final String serviceType;
  final String serviceLabel;
  final int originZoneId;
  final String originZoneName;
  final int destinationZoneId;
  final String destinationZoneName;
  final double distanceKm;
  final int etaMinutes;
  final int baseFareIdr;
  final int distanceFareIdr;
  final int weightSurchargeIdr;
  final int jastipFeeIdr;
  final int subtotalDeliveryIdr;
  final int discountIdr;
  final int deliveryFeeTotalIdr;
  final int estimatedItemCostIdr;
  final int grandTotalIdr;
  final bool promoValid;
  final String? promoCode;
  final String? promoMessage;

  factory OrderQuoteModel.fromJson(Map<String, dynamic> json) {
    return OrderQuoteModel(
      serviceType: json['service_type']?.toString() ?? 'makanan',
      serviceLabel: json['service_label']?.toString() ?? 'Makanan',
      originZoneId: parseInt(json['origin_zone_id']),
      originZoneName: json['origin_zone_name']?.toString() ?? '',
      destinationZoneId: parseInt(json['destination_zone_id']),
      destinationZoneName: json['destination_zone_name']?.toString() ?? '',
      distanceKm: parseDouble(json['distance_km']),
      etaMinutes: parseInt(json['eta_minutes'], 15),
      baseFareIdr: parseInt(json['base_fare_idr']),
      distanceFareIdr: parseInt(json['distance_fare_idr']),
      weightSurchargeIdr: parseInt(json['weight_surcharge_idr']),
      jastipFeeIdr: parseInt(json['jastip_fee_idr']),
      subtotalDeliveryIdr: parseInt(json['subtotal_delivery_idr']),
      discountIdr: parseInt(json['discount_idr']),
      deliveryFeeTotalIdr: parseInt(json['delivery_fee_total_idr']),
      estimatedItemCostIdr: parseInt(json['estimated_item_cost_idr']),
      grandTotalIdr: parseInt(json['grand_total_idr']),
      promoValid: parseBool(json['promo_valid']),
      promoCode: json['promo_code']?.toString(),
      promoMessage: json['promo_message']?.toString(),
    );
  }
}

class OrderItemModel {
  const OrderItemModel({
    this.id,
    required this.itemName,
    required this.qty,
    this.unit,
    this.notes,
    this.estimatedPriceIdr = 0,
  });

  final int? id;
  final String itemName;
  final int qty;
  final String? unit;
  final String? notes;
  final int estimatedPriceIdr;

  Map<String, dynamic> toPayload() => {
        'item_name': itemName,
        'qty': qty,
        if (unit != null && unit!.isNotEmpty) 'unit': unit,
        if (notes != null && notes!.isNotEmpty) 'notes': notes,
        'estimated_price_idr': estimatedPriceIdr,
      };

  factory OrderItemModel.fromJson(Map<String, dynamic> json) {
    return OrderItemModel(
      id: json['id'] != null ? parseInt(json['id']) : null,
      itemName: json['item_name']?.toString() ?? '',
      qty: parseInt(json['qty'], 1),
      unit: json['unit']?.toString(),
      notes: json['notes']?.toString(),
      estimatedPriceIdr: parseInt(json['estimated_price_idr']),
    );
  }
}

class OrderStatusLogModel {
  const OrderStatusLogModel({
    this.fromStatus,
    required this.toStatus,
    required this.statusLabel,
    this.note,
    this.createdAt,
    this.timeLabel,
  });

  final String? fromStatus;
  final String toStatus;
  final String statusLabel;
  final String? note;
  final String? createdAt;
  final String? timeLabel;

  factory OrderStatusLogModel.fromJson(Map<String, dynamic> json) {
    return OrderStatusLogModel(
      fromStatus: json['from_status']?.toString(),
      toStatus: json['to_status']?.toString() ?? '',
      statusLabel: json['status_label']?.toString() ?? '',
      note: json['note']?.toString(),
      createdAt: json['created_at']?.toString(),
      timeLabel: json['time_label']?.toString(),
    );
  }
}

class OrderReviewModel {
  const OrderReviewModel({
    required this.id,
    required this.rating,
    this.comment,
    this.createdAt,
  });

  final int id;
  final int rating;
  final String? comment;
  final String? createdAt;

  factory OrderReviewModel.fromJson(Map<String, dynamic> json) {
    return OrderReviewModel(
      id: parseInt(json['id']),
      rating: parseInt(json['rating'], 5),
      comment: json['comment']?.toString(),
      createdAt: json['created_at']?.toString(),
    );
  }
}

class OrderCourierSummary {
  const OrderCourierSummary({
    this.id,
    required this.name,
    this.phone,
    this.vehicleType,
    this.vehiclePlate,
    this.ratingAvg = 5.0,
  });

  final int? id;
  final String name;
  final String? phone;
  final String? vehicleType;
  final String? vehiclePlate;
  final double ratingAvg;

  factory OrderCourierSummary.fromJson(Map<String, dynamic> json) {
    return OrderCourierSummary(
      id: json['id'] != null ? parseInt(json['id']) : null,
      name: (json['name'] ?? json['first_name'] ?? 'Mitra Kurir').toString(),
      phone: json['phone']?.toString(),
      vehicleType: json['vehicle_type']?.toString(),
      vehiclePlate:
          (json['vehicle_plate'] ?? json['masked_plate'])?.toString(),
      ratingAvg: parseDouble(json['rating_avg'], 5.0),
    );
  }
}

class OrderCustomerSummary {
  const OrderCustomerSummary({
    required this.id,
    required this.name,
    required this.phone,
  });

  final int id;
  final String name;
  final String phone;

  factory OrderCustomerSummary.fromJson(Map<String, dynamic> json) {
    return OrderCustomerSummary(
      id: parseInt(json['id']),
      name: json['name']?.toString() ?? 'Pelanggan',
      phone: json['phone']?.toString() ?? '',
    );
  }
}

class OrderModel {
  const OrderModel({
    required this.id,
    required this.resiNumber,
    required this.serviceType,
    required this.serviceLabel,
    required this.status,
    required this.statusLabel,
    required this.paymentMethod,
    required this.paymentLabel,
    this.originZone,
    this.destinationZone,
    required this.pickupAddress,
    required this.pickupContactName,
    required this.pickupContactPhone,
    required this.dropoffAddress,
    required this.recipientName,
    required this.recipientPhone,
    this.merchantName,
    this.packageDescription,
    this.isFragile = false,
    this.estimatedWeightKg = 1.0,
    this.distanceKm = 2.0,
    this.etaMinutes = 15,
    this.baseFareIdr = 0,
    this.distanceFareIdr = 0,
    this.weightSurchargeIdr = 0,
    this.jastipFeeIdr = 0,
    this.discountIdr = 0,
    this.deliveryFeeTotalIdr = 0,
    this.estimatedItemCostIdr = 0,
    this.grandTotalIdr = 0,
    this.platformCommissionIdr = 0,
    this.courierNetEarningIdr = 0,
    this.handoverPin,
    this.customerNotes,
    this.cancelReason,
    this.pickupProofPhotoUrl,
    this.deliveryProofPhotoUrl,
    this.summary,
    this.courier,
    this.customer,
    this.items = const [],
    this.logs = const [],
    this.review,
    this.createdAt,
  });

  final int id;
  final String resiNumber;
  final String serviceType;
  final String serviceLabel;
  final String status;
  final String statusLabel;
  final String paymentMethod;
  final String paymentLabel;
  final ZoneModel? originZone;
  final ZoneModel? destinationZone;
  final String pickupAddress;
  final String pickupContactName;
  final String pickupContactPhone;
  final String dropoffAddress;
  final String recipientName;
  final String recipientPhone;
  final String? merchantName;
  final String? packageDescription;
  final bool isFragile;
  final double estimatedWeightKg;
  final double distanceKm;
  final int etaMinutes;
  final int baseFareIdr;
  final int distanceFareIdr;
  final int weightSurchargeIdr;
  final int jastipFeeIdr;
  final int discountIdr;
  final int deliveryFeeTotalIdr;
  final int estimatedItemCostIdr;
  final int grandTotalIdr;
  final int platformCommissionIdr;
  final int courierNetEarningIdr;
  final String? handoverPin;
  final String? customerNotes;
  final String? cancelReason;
  final String? pickupProofPhotoUrl;
  final String? deliveryProofPhotoUrl;
  final String? summary;
  final OrderCourierSummary? courier;
  final OrderCustomerSummary? customer;
  final List<OrderItemModel> items;
  final List<OrderStatusLogModel> logs;
  final OrderReviewModel? review;
  final String? createdAt;

  bool get isOngoing =>
      status != 'selesai' && status != 'dibatalkan';

  bool get isTalanganService =>
      serviceType == 'makanan' ||
      serviceType == 'minuman' ||
      serviceType == 'pasar';

  String get routeTitle =>
      '${originZone?.name.replaceFirst('Kecamatan ', '') ?? 'Asal'} → ${destinationZone?.name.replaceFirst('Kecamatan ', '') ?? 'Tujuan'}';

  factory OrderModel.fromJson(Map<String, dynamic> json) {
    final rawOrigin = json['origin_zone'] as Map<String, dynamic>?;
    final rawDest = json['destination_zone'] as Map<String, dynamic>?;
    final rawCourier = json['courier'] as Map<String, dynamic>?;
    final rawCustomer = json['customer'] as Map<String, dynamic>?;
    final rawReview = json['review'] as Map<String, dynamic>?;
    final rawItems = json['items'] as List? ?? [];
    final rawLogs = json['logs'] as List? ?? [];

    return OrderModel(
      id: parseInt(json['id']),
      resiNumber: json['resi_number']?.toString() ?? '',
      serviceType: json['service_type']?.toString() ?? 'makanan',
      serviceLabel: json['service_label']?.toString() ?? 'Makanan',
      status: json['status']?.toString() ?? 'menunggu_kurir',
      statusLabel: json['status_label']?.toString() ?? '',
      paymentMethod: json['payment_method']?.toString() ?? 'tunai_penjemput',
      paymentLabel: json['payment_label']?.toString() ?? 'Tunai di Penjemput',
      originZone: rawOrigin != null ? ZoneModel.fromJson(rawOrigin) : null,
      destinationZone: rawDest != null ? ZoneModel.fromJson(rawDest) : null,
      pickupAddress: json['pickup_address']?.toString() ?? '',
      pickupContactName: json['pickup_contact_name']?.toString() ?? '',
      pickupContactPhone: json['pickup_contact_phone']?.toString() ?? '',
      dropoffAddress: json['dropoff_address']?.toString() ?? '',
      recipientName: json['recipient_name']?.toString() ?? '',
      recipientPhone: json['recipient_phone']?.toString() ?? '',
      merchantName: json['merchant_name']?.toString(),
      packageDescription: json['package_description']?.toString(),
      isFragile: parseBool(json['is_fragile']),
      estimatedWeightKg: parseDouble(json['estimated_weight_kg'], 1.0),
      distanceKm: parseDouble(json['distance_km'], 2.0),
      etaMinutes: parseInt(json['eta_minutes'], 15),
      baseFareIdr: parseInt(json['base_fare_idr']),
      distanceFareIdr: parseInt(json['distance_fare_idr']),
      weightSurchargeIdr: parseInt(json['weight_surcharge_idr']),
      jastipFeeIdr: parseInt(json['jastip_fee_idr']),
      discountIdr: parseInt(json['discount_idr']),
      deliveryFeeTotalIdr: parseInt(json['delivery_fee_total_idr']),
      estimatedItemCostIdr: parseInt(json['estimated_item_cost_idr']),
      grandTotalIdr: parseInt(json['grand_total_idr']),
      platformCommissionIdr: parseInt(json['platform_commission_idr']),
      courierNetEarningIdr: parseInt(json['courier_net_earning_idr']),
      handoverPin: json['handover_pin']?.toString(),
      customerNotes: json['customer_notes']?.toString(),
      cancelReason: json['cancel_reason']?.toString(),
      pickupProofPhotoUrl: AppConfig.resolveMediaUrl(
        json['pickup_proof_photo_url']?.toString(),
      ),
      deliveryProofPhotoUrl: AppConfig.resolveMediaUrl(
        json['delivery_proof_photo_url']?.toString(),
      ),
      summary: json['summary']?.toString(),
      courier:
          rawCourier != null ? OrderCourierSummary.fromJson(rawCourier) : null,
      customer: rawCustomer != null
          ? OrderCustomerSummary.fromJson(rawCustomer)
          : null,
      items: rawItems
          .whereType<Map<String, dynamic>>()
          .map(OrderItemModel.fromJson)
          .toList(),
      logs: rawLogs
          .whereType<Map<String, dynamic>>()
          .map(OrderStatusLogModel.fromJson)
          .toList(),
      review:
          rawReview != null ? OrderReviewModel.fromJson(rawReview) : null,
      createdAt: json['created_at']?.toString(),
    );
  }
}

class OrderMessageModel {
  const OrderMessageModel({
    required this.id,
    required this.orderId,
    required this.senderId,
    required this.senderName,
    required this.senderRole,
    required this.message,
    this.timeLabel,
    this.createdAt,
  });

  final int id;
  final int orderId;
  final int senderId;
  final String senderName;
  final String senderRole;
  final String message;
  final String? timeLabel;
  final String? createdAt;

  factory OrderMessageModel.fromJson(Map<String, dynamic> json) {
    return OrderMessageModel(
      id: parseInt(json['id']),
      orderId: parseInt(json['order_id']),
      senderId: parseInt(json['sender_id']),
      senderName: json['sender_name']?.toString() ?? '',
      senderRole: json['sender_role']?.toString() ?? 'customer',
      message: json['message']?.toString() ?? '',
      timeLabel: json['time_label']?.toString(),
      createdAt: json['created_at']?.toString(),
    );
  }
}
