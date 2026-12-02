import 'json_helpers.dart';

class AppUser {
  const AppUser({
    required this.id,
    required this.name,
    required this.email,
    required this.phone,
    required this.role,
    required this.isActive,
  });

  final int id;
  final String name;
  final String email;
  final String phone;
  final String role;
  final bool isActive;

  String get firstName {
    final parts = name.trim().split(RegExp(r'\s+'));
    return parts.isEmpty || parts.first.isEmpty ? 'Sobat' : parts.first;
  }

  bool get isCustomer => role == 'customer';
  bool get isCourier => role == 'courier';
  bool get isAdmin => role == 'admin';

  factory AppUser.fromJson(Map<String, dynamic> json) {
    return AppUser(
      id: parseInt(json['id']),
      name: json['name']?.toString() ?? '',
      email: json['email']?.toString() ?? '',
      phone: json['phone']?.toString() ?? '',
      role: json['role']?.toString() ?? 'customer',
      isActive: parseBool(json['is_active'], true),
    );
  }
}

class CourierProfile {
  const CourierProfile({
    required this.id,
    required this.homeZoneId,
    this.homeZoneName,
    required this.vehicleType,
    required this.vehiclePlate,
    required this.verificationStatus,
    this.rejectionReason,
    required this.isOnline,
    required this.depositBalanceIdr,
    required this.ratingAvg,
    required this.completedOrdersCount,
    this.verifiedAt,
  });

  final int id;
  final int homeZoneId;
  final String? homeZoneName;
  final String vehicleType;
  final String vehiclePlate;
  final String verificationStatus;
  final String? rejectionReason;
  final bool isOnline;
  final int depositBalanceIdr;
  final double ratingAvg;
  final int completedOrdersCount;
  final String? verifiedAt;

  bool get isActive => verificationStatus == 'active';
  bool get isPending => verificationStatus == 'pending_verification';
  bool get isSuspended => verificationStatus == 'suspended';
  bool get isRejected => verificationStatus == 'rejected';

  CourierProfile copyWith({
    bool? isOnline,
    int? depositBalanceIdr,
  }) {
    return CourierProfile(
      id: id,
      homeZoneId: homeZoneId,
      homeZoneName: homeZoneName,
      vehicleType: vehicleType,
      vehiclePlate: vehiclePlate,
      verificationStatus: verificationStatus,
      rejectionReason: rejectionReason,
      isOnline: isOnline ?? this.isOnline,
      depositBalanceIdr: depositBalanceIdr ?? this.depositBalanceIdr,
      ratingAvg: ratingAvg,
      completedOrdersCount: completedOrdersCount,
      verifiedAt: verifiedAt,
    );
  }

  factory CourierProfile.fromJson(Map<String, dynamic> json) {
    return CourierProfile(
      id: parseInt(json['id']),
      homeZoneId: parseInt(json['home_zone_id']),
      homeZoneName: json['home_zone_name']?.toString(),
      vehicleType: json['vehicle_type']?.toString() ?? '',
      vehiclePlate: json['vehicle_plate']?.toString() ?? '',
      verificationStatus:
          json['verification_status']?.toString() ?? 'pending_verification',
      rejectionReason: json['rejection_reason']?.toString(),
      isOnline: parseBool(json['is_online']),
      depositBalanceIdr: parseInt(json['deposit_balance_idr']),
      ratingAvg: parseDouble(json['rating_avg'], 5.0),
      completedOrdersCount: parseInt(json['completed_orders_count']),
      verifiedAt: json['verified_at']?.toString(),
    );
  }
}

class UserStats {
  const UserStats({
    this.completedOrders = 0,
    this.ongoingOrders = 0,
    this.savedAddresses = 0,
    this.todayCompleted = 0,
    this.todayEarningIdr = 0,
    this.pendingCodIdr = 0,
  });

  final int completedOrders;
  final int ongoingOrders;
  final int savedAddresses;
  final int todayCompleted;
  final int todayEarningIdr;
  final int pendingCodIdr;

  factory UserStats.fromJson(Map<String, dynamic>? json) {
    if (json == null) return const UserStats();
    return UserStats(
      completedOrders: parseInt(json['completed_orders']),
      ongoingOrders: parseInt(json['ongoing_orders']),
      savedAddresses: parseInt(json['saved_addresses']),
      todayCompleted: parseInt(json['today_completed']),
      todayEarningIdr: parseInt(json['today_earning_idr']),
      pendingCodIdr: parseInt(json['pending_cod_idr']),
    );
  }
}

class AuthSession {
  const AuthSession({
    required this.user,
    this.courierProfile,
    this.stats = const UserStats(),
  });

  final AppUser user;
  final CourierProfile? courierProfile;
  final UserStats stats;

  AuthSession copyWith({
    AppUser? user,
    CourierProfile? courierProfile,
    UserStats? stats,
  }) {
    return AuthSession(
      user: user ?? this.user,
      courierProfile: courierProfile ?? this.courierProfile,
      stats: stats ?? this.stats,
    );
  }

  factory AuthSession.fromJson(Map<String, dynamic> data) {
    final userMap = data['user'] as Map<String, dynamic>? ?? {};
    final profileMap = data['courier_profile'] as Map<String, dynamic>?;
    final statsMap = data['stats'] as Map<String, dynamic>?;
    return AuthSession(
      user: AppUser.fromJson(userMap),
      courierProfile:
          profileMap != null ? CourierProfile.fromJson(profileMap) : null,
      stats: UserStats.fromJson(statsMap),
    );
  }
}
