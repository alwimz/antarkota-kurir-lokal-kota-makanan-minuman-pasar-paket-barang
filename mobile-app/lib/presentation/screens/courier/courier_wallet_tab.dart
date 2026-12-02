import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/wallet_models.dart';
import '../../widgets/antarkota_widgets.dart';
import 'courier_wallet_history.dart';
import 'courier_wallet_sheets.dart';

class CourierWalletTab extends StatefulWidget {
  const CourierWalletTab({super.key, required this.deps});

  final AppDependencies deps;

  @override
  State<CourierWalletTab> createState() => _CourierWalletTabState();
}

class _CourierWalletTabState extends State<CourierWalletTab> {
  bool _loading = true;
  String? _error;
  CourierWalletSummaryModel? _wallet;
  int _tabIdx = 0;

  @override
  void initState() {
    super.initState();
    _loadWallet();
  }

  Future<void> _loadWallet() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final w = await widget.deps.courier.fetchWallet();
      if (!mounted) return;
      setState(() {
        _wallet = w;
        _loading = false;
      });
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.message;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = 'Gagal memuat dompet kurir: $e';
        _loading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.canvas,
      body: SafeArea(
        child: RefreshIndicator(
          onRefresh: _loadWallet,
          child: SingleChildScrollView(
            physics: const AlwaysScrollableScrollPhysics(),
            padding: const EdgeInsets.fromLTRB(18, 16, 18, 28),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Dompet Mitra Kurir',
                  style: TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.w800,
                    color: AppColors.inkPrimary,
                  ),
                ),
                const SizedBox(height: 14),
                if (_error != null) ...[
                  ErrorBanner(message: _error!, onRetry: _loadWallet),
                  const SizedBox(height: 14),
                ],
                if (_loading || _wallet == null)
                  const ShimmerLoadingList(itemCount: 3)
                else ...[
                  _buildBalanceCard(_wallet!),
                  const SizedBox(height: 16),
                  _buildSubTabs(),
                  const SizedBox(height: 12),
                  CourierWalletHistoryList(
                    wallet: _wallet!,
                    tabIdx: _tabIdx,
                  ),
                ],
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildBalanceCard(CourierWalletSummaryModel w) {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        gradient: AppColors.cobaltGradient,
        borderRadius: BorderRadius.circular(24),
        boxShadow: AppColors.floatingShadow,
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Saldo Deposit Tersedia',
            style: TextStyle(
              fontSize: 12.5,
              fontWeight: FontWeight.w600,
              color: Color(0xFFDBEAFE),
            ),
          ),
          const SizedBox(height: 4),
          Text(
            AppFormat.rupiah(w.depositBalanceIdr),
            style: const TextStyle(
              fontSize: 28,
              fontWeight: FontWeight.w800,
              color: Colors.white,
            ).merge(AppFormat.tabular),
          ),
          const SizedBox(height: 14),
          Row(
            children: [
              Expanded(
                child: _miniStat('Setoran COD', AppFormat.rupiah(w.pendingCodIdr)),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: _miniStat(
                  'Pendapatan Hari Ini',
                  AppFormat.rupiah(w.todayEarningIdr),
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),
          Row(
            children: [
              Expanded(
                child: SizedBox(
                  height: 48,
                  child: ElevatedButton.icon(
                    onPressed: () => showTopupSheet(
                      context,
                      deps: widget.deps,
                      onSuccess: () {
                        if (!mounted) return;
                        showAppSnackBar(
                          context,
                          'Pengajuan Top-Up berhasil dikirim!',
                        );
                        _loadWallet();
                      },
                    ),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.white,
                      foregroundColor: AppColors.primaryDeep,
                      padding: const EdgeInsets.symmetric(horizontal: 10),
                    ),
                    icon: const Icon(LucideIcons.plusCircle, size: 16),
                    label: const Text(
                      'Top-Up',
                      maxLines: 1,
                      style: TextStyle(fontSize: 13.5),
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: SizedBox(
                  height: 48,
                  child: ElevatedButton.icon(
                    onPressed: () => showWithdrawSheet(
                      context,
                      deps: widget.deps,
                      availableBalance: w.depositBalanceIdr,
                      onSuccess: () {
                        if (!mounted) return;
                        showAppSnackBar(
                          context,
                          'Pengajuan Withdraw berhasil dikirim!',
                        );
                        _loadWallet();
                      },
                    ),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppColors.secondary,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(horizontal: 10),
                    ),
                    icon: const Icon(LucideIcons.arrowUpRight, size: 16),
                    label: const Text(
                      'Tarik Saldo',
                      maxLines: 1,
                      style: TextStyle(fontSize: 13.5),
                    ),
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _miniStat(String label, String val) {
    return Container(
      padding: const EdgeInsets.all(10),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.14),
        borderRadius: BorderRadius.circular(14),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            label,
            style: const TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w600,
              color: Color(0xFFDBEAFE),
            ),
          ),
          const SizedBox(height: 2),
          Text(
            val,
            style: const TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.w800,
              color: Colors.white,
            ).merge(AppFormat.tabular),
          ),
        ],
      ),
    );
  }

  Widget _buildSubTabs() {
    const labels = ['Mutasi Saldo', 'Top-Up', 'Withdraw'];
    return Container(
      padding: const EdgeInsets.all(4),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(999),
        boxShadow: AppColors.cardShadow,
      ),
      child: Row(
        children: List.generate(3, (i) {
          final active = _tabIdx == i;
          return Expanded(
            child: GestureDetector(
              onTap: () => setState(() => _tabIdx = i),
              child: AnimatedContainer(
                duration: const Duration(milliseconds: 200),
                padding: const EdgeInsets.symmetric(vertical: 10),
                decoration: BoxDecoration(
                  color: active ? AppColors.primary : Colors.transparent,
                  borderRadius: BorderRadius.circular(999),
                ),
                child: Text(
                  labels[i],
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    fontSize: 12.5,
                    fontWeight: FontWeight.w800,
                    color: active ? Colors.white : AppColors.inkSecondary,
                  ),
                ),
              ),
            ),
          );
        }),
      ),
    );
  }
}
