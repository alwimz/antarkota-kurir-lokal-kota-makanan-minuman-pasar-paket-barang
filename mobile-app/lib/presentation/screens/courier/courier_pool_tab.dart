import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../../domain/models/user_models.dart';
import '../../widgets/antarkota_widgets.dart';
import 'courier_pool_widgets.dart';

class CourierPoolTab extends StatefulWidget {
  const CourierPoolTab({
    super.key,
    required this.deps,
    required this.session,
    required this.onSessionUpdated,
    required this.onOrderTaken,
    required this.onGoWallet,
  });

  final AppDependencies deps;
  final AuthSession session;
  final ValueChanged<AuthSession> onSessionUpdated;
  final ValueChanged<OrderModel> onOrderTaken;
  final VoidCallback onGoWallet;

  @override
  State<CourierPoolTab> createState() => _CourierPoolTabState();
}

class _CourierPoolTabState extends State<CourierPoolTab> {
  bool _loading = true;
  bool _togglingOnline = false;
  int? _takingOrderId;
  String? _error;
  String? _serviceFilter;
  bool _onlyHomeZone = false;
  List<OrderModel> _pool = [];
  int _minDepositIdr = 20000;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final results = await Future.wait([
        widget.deps.auth.fetchMe(),
        widget.deps.publicRepo.fetchPublicSettings(),
        widget.deps.courier.fetchPool(
          serviceType: _serviceFilter,
          zoneId: _onlyHomeZone ? widget.session.courierProfile?.homeZoneId : null,
        ),
      ]);
      if (!mounted) return;
      final freshSession = results[0] as AuthSession;
      final settings = results[1] as dynamic;
      final pool = results[2] as List<OrderModel>;
      widget.onSessionUpdated(freshSession);
      setState(() {
        _minDepositIdr = settings.minCourierDepositIdr as int;
        _pool = pool;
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
        _error = 'Gagal memuat Bursa Order: $e';
        _loading = false;
      });
    }
  }

  Future<void> _toggleOnline(bool next) async {
    if (_togglingOnline) return;
    setState(() => _togglingOnline = true);
    try {
      final online = await widget.deps.courier.setAvailability(next);
      if (!mounted) return;
      final updatedProfile = widget.session.courierProfile?.copyWith(
        isOnline: online,
      );
      if (updatedProfile != null) {
        widget.onSessionUpdated(
          widget.session.copyWith(courierProfile: updatedProfile),
        );
      }
      setState(() => _togglingOnline = false);
      showAppSnackBar(
        context,
        online ? 'Anda sekarang Online Siap Narik!' : 'Status diubah ke Offline.',
      );
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() => _togglingOnline = false);
      showAppSnackBar(context, e.message, isError: true);
    } catch (e) {
      if (!mounted) return;
      setState(() => _togglingOnline = false);
      showAppSnackBar(context, 'Gagal mengubah status: $e', isError: true);
    }
  }

  Future<void> _takeOrder(OrderModel order) async {
    if (_takingOrderId != null) return;
    setState(() => _takingOrderId = order.id);
    try {
      final taken = await widget.deps.courier.takeOrder(order.id);
      if (!mounted) return;
      setState(() => _takingOrderId = null);
      showAppSnackBar(
        context,
        'Order #${taken.resiNumber} berhasil diambil! Segera menuju jemput.',
      );
      widget.onOrderTaken(taken);
      _loadData();
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() => _takingOrderId = null);
      if (e.statusCode == 422 || e.errorCode == 'INSUFFICIENT_DEPOSIT') {
        _showDepositDialog(e.message);
      } else {
        showAppSnackBar(context, e.message, isError: true);
        if (e.statusCode == 409) _loadData();
      }
    } catch (e) {
      if (!mounted) return;
      setState(() => _takingOrderId = null);
      showAppSnackBar(context, 'Gagal mengambil order: $e', isError: true);
    }
  }

  void _showDepositDialog(String message) {
    showDialog<void>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Saldo Deposit Tidak Cukup'),
        content: Text(message),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(ctx).pop(),
            child: const Text('Nanti'),
          ),
          ElevatedButton(
            onPressed: () {
              Navigator.of(ctx).pop();
              widget.onGoWallet();
            },
            style: ElevatedButton.styleFrom(minimumSize: const Size(120, 44)),
            child: const Text('Top-Up Saldo'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final profile = widget.session.courierProfile;
    final deposit = profile?.depositBalanceIdr ?? 0;
    final isOnline = profile?.isOnline ?? false;
    final lowDeposit = deposit < _minDepositIdr;

    return RefreshIndicator(
      onRefresh: _loadData,
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            CourierHeaderCard(
              session: widget.session,
              isOnline: isOnline,
              deposit: deposit,
              lowDeposit: lowDeposit,
              togglingOnline: _togglingOnline,
              onToggleOnline: _toggleOnline,
              onGoWallet: widget.onGoWallet,
            ),
            Padding(
              padding: const EdgeInsets.fromLTRB(18, 14, 18, 28),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  if (lowDeposit) ...[
                    _buildLowDepositBanner(),
                    const SizedBox(height: 12),
                  ],
                  _buildFilters(),
                  const SizedBox(height: 14),
                  if (_error != null) ...[
                    ErrorBanner(message: _error!, onRetry: _loadData),
                    const SizedBox(height: 14),
                  ],
                  if (_loading)
                    const ShimmerLoadingList(itemCount: 3)
                  else if (_pool.isEmpty)
                    EmptyStateCard(
                      title: 'Bursa Order Kota Sedang Tenang',
                      subtitle:
                          'Belum ada order baru yang menunggu kurir saat ini. Tarik ke bawah untuk menyegarkan bursa.',
                      ctaLabel: 'Segarkan Bursa Order',
                      onCtaPressed: _loadData,
                    )
                  else
                    Column(
                      children: _pool
                          .map(
                            (o) => Padding(
                              padding: const EdgeInsets.only(bottom: 14),
                              child: CourierPoolCard(
                                order: o,
                                taking: _takingOrderId == o.id,
                                onTake: () => _takeOrder(o),
                              ),
                            ),
                          )
                          .toList(),
                    ),
                  const SizedBox(height: 6),
                  LayeredCard(
                    color: AppColors.primarySoft,
                    padding: const EdgeInsets.all(14),
                    child: Row(
                      children: [
                        const Icon(
                          LucideIcons.shieldCheck,
                          color: AppColors.primary,
                          size: 20,
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const Text(
                                'Aturan Ambil Order & Komisi Kota',
                                style: TextStyle(
                                  fontSize: 13,
                                  fontWeight: FontWeight.w800,
                                  color: AppColors.primaryDeep,
                                ),
                              ),
                              const SizedBox(height: 2),
                              Text(
                                'Saldo deposit minimal ${AppFormat.rupiah(_minDepositIdr)}. Selalu minta PIN 4-digit penerima sebelum menyelesaikan pengantaran.',
                                style: const TextStyle(
                                  fontSize: 12,
                                  color: AppColors.inkSecondary,
                                  height: 1.4,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildLowDepositBanner() {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppColors.warningSoft,
        borderRadius: BorderRadius.circular(18),
      ),
      child: Row(
        children: [
          const Icon(LucideIcons.triangleAlert, color: AppColors.warning),
          const SizedBox(width: 10),
          Expanded(
            child: Text(
              'Deposit di bawah minimal (${AppFormat.rupiah(_minDepositIdr)}). Top-Up dulu agar bisa ambil order.',
              style: const TextStyle(
                fontSize: 12.5,
                fontWeight: FontWeight.w700,
                color: Color(0xFF92400E),
              ),
            ),
          ),
          TextButton(
            onPressed: widget.onGoWallet,
            child: const Text(
              'Top-Up',
              style: TextStyle(fontWeight: FontWeight.w800),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildFilters() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            const Text(
              'Bursa Order Kota',
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.w800,
                color: AppColors.inkPrimary,
              ),
            ),
            FilterChip(
              label: const Text('Zona Saya'),
              selected: _onlyHomeZone,
              onSelected: (v) {
                setState(() => _onlyHomeZone = v);
                _loadData();
              },
            ),
          ],
        ),
        const SizedBox(height: 8),
        SizedBox(
          height: 38,
          child: ListView(
            scrollDirection: Axis.horizontal,
            children: [
              Padding(
                padding: const EdgeInsets.only(right: 8),
                child: ChoiceChip(
                  label: const Text('Semua'),
                  selected: _serviceFilter == null,
                  onSelected: (_) {
                    setState(() => _serviceFilter = null);
                    _loadData();
                  },
                ),
              ),
              ...AppServiceMeta.all.map(
                (s) => Padding(
                  padding: const EdgeInsets.only(right: 8),
                  child: ChoiceChip(
                    label: Text(s.label),
                    selected: _serviceFilter == s.code,
                    onSelected: (_) {
                      setState(() => _serviceFilter = s.code);
                      _loadData();
                    },
                  ),
                ),
              ),
            ],
          ),
        ),
      ],
    );
  }
}
