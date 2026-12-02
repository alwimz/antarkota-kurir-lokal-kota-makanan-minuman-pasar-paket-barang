import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/wallet_models.dart';
import '../../widgets/antarkota_widgets.dart';

class CourierWalletHistoryList extends StatelessWidget {
  const CourierWalletHistoryList({
    super.key,
    required this.wallet,
    required this.tabIdx,
  });

  final CourierWalletSummaryModel wallet;
  final int tabIdx;

  @override
  Widget build(BuildContext context) {
    if (tabIdx == 0) {
      if (wallet.transactions.isEmpty) {
        return const EmptyStateCard(
          title: 'Belum Ada Mutasi Saldo',
          subtitle:
              'Riwayat pendapatan ongkir, komisi, dan top-up akan muncul di sini.',
        );
      }
      return Column(
        children: wallet.transactions
            .map(
              (tx) => Padding(
                padding: const EdgeInsets.only(bottom: 10),
                child: LayeredCard(
                  padding: const EdgeInsets.all(14),
                  child: Row(
                    children: [
                      CircleAvatar(
                        backgroundColor: tx.isCredit
                            ? AppColors.mintSoft
                            : AppColors.dangerSoft,
                        child: Icon(
                          tx.isCredit
                              ? LucideIcons.arrowDownLeft
                              : LucideIcons.arrowUpRight,
                          size: 18,
                          color: tx.isCredit ? AppColors.mint : AppColors.danger,
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              tx.description,
                              style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.w700,
                              ),
                            ),
                            Text(
                              'Saldo akhir: ${AppFormat.rupiah(tx.balanceAfterIdr)}',
                              style: const TextStyle(
                                fontSize: 11.5,
                                color: AppColors.inkMuted,
                              ).merge(AppFormat.tabular),
                            ),
                          ],
                        ),
                      ),
                      Text(
                        '${tx.isCredit ? '+' : ''}${AppFormat.rupiah(tx.amountIdr)}',
                        style: TextStyle(
                          fontSize: 13.5,
                          fontWeight: FontWeight.w800,
                          color: tx.isCredit ? AppColors.mint : AppColors.danger,
                        ).merge(AppFormat.tabular),
                      ),
                    ],
                  ),
                ),
              ),
            )
            .toList(),
      );
    }

    if (tabIdx == 1) {
      if (wallet.topups.isEmpty) {
        return const EmptyStateCard(
          title: 'Belum Ada Pengajuan Top-Up',
          subtitle:
              'Ajukan top-up deposit kapan saja agar selalu siap menerima order.',
        );
      }
      return Column(
        children: wallet.topups
            .map(
              (t) => Padding(
                padding: const EdgeInsets.only(bottom: 10),
                child: LayeredCard(
                  padding: const EdgeInsets.all(14),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              AppFormat.rupiah(t.amountIdr),
                              style: const TextStyle(
                                fontSize: 15,
                                fontWeight: FontWeight.w800,
                              ).merge(AppFormat.tabular),
                            ),
                            Text(
                              t.bankSender,
                              style: const TextStyle(
                                fontSize: 12.5,
                                color: AppColors.inkSecondary,
                              ),
                            ),
                            if (t.adminNote != null && t.adminNote!.isNotEmpty)
                              Text(
                                'Catatan: ${t.adminNote}',
                                style: const TextStyle(
                                  fontSize: 11.5,
                                  color: AppColors.danger,
                                ),
                              ),
                          ],
                        ),
                      ),
                      _approvalPill(t.status),
                    ],
                  ),
                ),
              ),
            )
            .toList(),
      );
    }

    if (wallet.withdraws.isEmpty) {
      return const EmptyStateCard(
        title: 'Belum Ada Pengajuan Withdraw',
        subtitle:
            'Tarik saldo pendapatan bersih Anda ke rekening bank atau e-wallet.',
      );
    }
    return Column(
      children: wallet.withdraws
          .map(
            (wd) => Padding(
              padding: const EdgeInsets.only(bottom: 10),
              child: LayeredCard(
                padding: const EdgeInsets.all(14),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            AppFormat.rupiah(wd.amountIdr),
                            style: const TextStyle(
                              fontSize: 15,
                              fontWeight: FontWeight.w800,
                            ).merge(AppFormat.tabular),
                          ),
                          Text(
                            '${wd.bankName} • ${wd.accountNumber} (${wd.accountHolder})',
                            style: const TextStyle(
                              fontSize: 12,
                              color: AppColors.inkSecondary,
                            ),
                          ),
                          if (wd.transferReference != null &&
                              wd.transferReference!.isNotEmpty)
                            Text(
                              'Ref: ${wd.transferReference}',
                              style: const TextStyle(
                                fontSize: 11.5,
                                color: AppColors.mint,
                                fontWeight: FontWeight.w700,
                              ),
                            ),
                        ],
                      ),
                    ),
                    _approvalPill(wd.status),
                  ],
                ),
              ),
            ),
          )
          .toList(),
    );
  }

  Widget _approvalPill(String status) {
    final color = status == 'approved'
        ? AppColors.mint
        : status == 'rejected'
            ? AppColors.danger
            : AppColors.warning;
    final bg = status == 'approved'
        ? AppColors.mintSoft
        : status == 'rejected'
            ? AppColors.dangerSoft
            : AppColors.warningSoft;
    final label = status == 'approved'
        ? 'Disetujui'
        : status == 'rejected'
            ? 'Ditolak'
            : 'Menunggu';

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
      decoration: BoxDecoration(
        color: bg,
        borderRadius: BorderRadius.circular(999),
      ),
      child: Text(
        label,
        style: TextStyle(
          fontSize: 11.5,
          fontWeight: FontWeight.w800,
          color: color,
        ),
      ),
    );
  }
}
