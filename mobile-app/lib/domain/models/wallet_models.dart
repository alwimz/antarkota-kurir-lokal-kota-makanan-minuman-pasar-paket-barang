import '../../core/app_config.dart';
import 'json_helpers.dart';

class WalletTransactionModel {
  const WalletTransactionModel({
    required this.id,
    required this.type,
    required this.amountIdr,
    required this.balanceBeforeIdr,
    required this.balanceAfterIdr,
    required this.description,
    this.createdAt,
  });

  final int id;
  final String type;
  final int amountIdr;
  final int balanceBeforeIdr;
  final int balanceAfterIdr;
  final String description;
  final String? createdAt;

  bool get isCredit => amountIdr >= 0;

  factory WalletTransactionModel.fromJson(Map<String, dynamic> json) {
    return WalletTransactionModel(
      id: parseInt(json['id']),
      type: json['type']?.toString() ?? 'topup',
      amountIdr: parseInt(json['amount_idr']),
      balanceBeforeIdr: parseInt(json['balance_before_idr']),
      balanceAfterIdr: parseInt(json['balance_after_idr']),
      description: json['description']?.toString() ?? '',
      createdAt: json['created_at']?.toString(),
    );
  }
}

class TopupRequestModel {
  const TopupRequestModel({
    required this.id,
    required this.amountIdr,
    required this.bankSender,
    this.proofImageUrl,
    required this.status,
    this.adminNote,
    this.createdAt,
  });

  final int id;
  final int amountIdr;
  final String bankSender;
  final String? proofImageUrl;
  final String status;
  final String? adminNote;
  final String? createdAt;

  factory TopupRequestModel.fromJson(Map<String, dynamic> json) {
    return TopupRequestModel(
      id: parseInt(json['id']),
      amountIdr: parseInt(json['amount_idr']),
      bankSender: json['bank_sender']?.toString() ?? '',
      proofImageUrl:
          AppConfig.resolveMediaUrl(json['proof_image_url']?.toString()),
      status: json['status']?.toString() ?? 'pending',
      adminNote: json['admin_note']?.toString(),
      createdAt: json['created_at']?.toString(),
    );
  }
}

class WithdrawRequestModel {
  const WithdrawRequestModel({
    required this.id,
    required this.amountIdr,
    required this.bankName,
    required this.accountNumber,
    required this.accountHolder,
    required this.status,
    this.transferReference,
    this.adminNote,
    this.createdAt,
  });

  final int id;
  final int amountIdr;
  final String bankName;
  final String accountNumber;
  final String accountHolder;
  final String status;
  final String? transferReference;
  final String? adminNote;
  final String? createdAt;

  factory WithdrawRequestModel.fromJson(Map<String, dynamic> json) {
    return WithdrawRequestModel(
      id: parseInt(json['id']),
      amountIdr: parseInt(json['amount_idr']),
      bankName: json['bank_name']?.toString() ?? '',
      accountNumber: json['account_number']?.toString() ?? '',
      accountHolder: json['account_holder']?.toString() ?? '',
      status: json['status']?.toString() ?? 'pending',
      transferReference: json['transfer_reference']?.toString(),
      adminNote: json['admin_note']?.toString(),
      createdAt: json['created_at']?.toString(),
    );
  }
}

class CourierWalletSummaryModel {
  const CourierWalletSummaryModel({
    required this.depositBalanceIdr,
    required this.minCourierDepositIdr,
    required this.pendingCodIdr,
    required this.todayEarningIdr,
    required this.transactions,
    required this.topups,
    required this.withdraws,
  });

  final int depositBalanceIdr;
  final int minCourierDepositIdr;
  final int pendingCodIdr;
  final int todayEarningIdr;
  final List<WalletTransactionModel> transactions;
  final List<TopupRequestModel> topups;
  final List<WithdrawRequestModel> withdraws;

  bool get isBelowMinDeposit => depositBalanceIdr < minCourierDepositIdr;

  factory CourierWalletSummaryModel.fromJson(Map<String, dynamic> json) {
    return CourierWalletSummaryModel(
      depositBalanceIdr: parseInt(json['deposit_balance_idr']),
      minCourierDepositIdr: parseInt(json['min_courier_deposit_idr'], 20000),
      pendingCodIdr: parseInt(json['pending_cod_idr']),
      todayEarningIdr: parseInt(json['today_earning_idr']),
      transactions: (json['transactions'] as List? ?? [])
          .whereType<Map<String, dynamic>>()
          .map(WalletTransactionModel.fromJson)
          .toList(),
      topups: (json['topups'] as List? ?? [])
          .whereType<Map<String, dynamic>>()
          .map(TopupRequestModel.fromJson)
          .toList(),
      withdraws: (json['withdraws'] as List? ?? [])
          .whereType<Map<String, dynamic>>()
          .map(WithdrawRequestModel.fromJson)
          .toList(),
    );
  }
}
