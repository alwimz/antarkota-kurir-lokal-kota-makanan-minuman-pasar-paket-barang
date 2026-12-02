import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../widgets/antarkota_widgets.dart';

class CustomerOrdersTab extends StatefulWidget {
  const CustomerOrdersTab({
    super.key,
    required this.deps,
    required this.onSelectOrder,
    required this.onCreateOrder,
  });

  final AppDependencies deps;
  final ValueChanged<OrderModel> onSelectOrder;
  final ValueChanged<String> onCreateOrder;

  @override
  State<CustomerOrdersTab> createState() => _CustomerOrdersTabState();
}

class _CustomerOrdersTabState extends State<CustomerOrdersTab> {
  final _searchCtrl = TextEditingController();
  String _statusGroup = 'ongoing';
  String? _serviceFilter;
  bool _loading = true;
  String? _error;
  List<OrderModel> _orders = [];
  int _monthlyOrders = 0;

  @override
  void initState() {
    super.initState();
    _loadOrders();
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  Future<void> _loadOrders() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final res = await widget.deps.customer.fetchOrders(
        statusGroup: _statusGroup,
        serviceType: _serviceFilter,
        search: _searchCtrl.text,
      );
      if (!mounted) return;
      setState(() {
        _orders = res.orders;
        _monthlyOrders = res.monthlyOrders;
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
        _error = 'Gagal memuat pesanan: $e';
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
          onRefresh: _loadOrders,
          child: SingleChildScrollView(
            physics: const AlwaysScrollableScrollPhysics(),
            padding: const EdgeInsets.fromLTRB(18, 16, 18, 28),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Pesanan Saya',
                  style: TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.w800,
                    color: AppColors.inkPrimary,
                  ),
                ),
                const SizedBox(height: 12),
                _buildSegmentedTabs(),
                const SizedBox(height: 12),
                TextField(
                  controller: _searchCtrl,
                  onSubmitted: (_) => _loadOrders(),
                  decoration: InputDecoration(
                    hintText: 'Cari nomor resi atau nama toko...',
                    fillColor: Colors.white,
                    prefixIcon: const Icon(LucideIcons.search, size: 18),
                    suffixIcon: IconButton(
                      onPressed: _loadOrders,
                      icon: const Icon(LucideIcons.arrowRight, size: 18),
                    ),
                  ),
                ),
                const SizedBox(height: 10),
                _buildServiceChips(),
                const SizedBox(height: 14),
                if (_error != null) ...[
                  ErrorBanner(message: _error!, onRetry: _loadOrders),
                  const SizedBox(height: 14),
                ],
                if (_loading)
                  const ShimmerLoadingList(itemCount: 3)
                else if (_orders.isEmpty)
                  EmptyStateCard(
                    title: _statusGroup == 'ongoing'
                        ? 'Belum Ada Pesanan Berjalan'
                        : 'Riwayat Pesanan Masih Kosong',
                    subtitle:
                        'Pesan makanan, minuman, titip belanja pasar, atau kirim paket dalam kota dengan cepat.',
                    ctaLabel: 'Buat Order Baru',
                    onCtaPressed: () => widget.onCreateOrder('makanan'),
                  )
                else
                  Column(
                    children: _orders
                        .map(
                          (o) => Padding(
                            padding: const EdgeInsets.only(bottom: 12),
                            child: _buildOrderCard(o),
                          ),
                        )
                        .toList(),
                  ),
                const SizedBox(height: 16),
                _buildMeaningfulSummaryFooter(),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildSegmentedTabs() {
    return Container(
      padding: const EdgeInsets.all(4),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(999),
        boxShadow: AppColors.cardShadow,
      ),
      child: Row(
        children: [
          _tabItem('ongoing', 'Sedang Berjalan'),
          _tabItem('past', 'Riwayat Selesai'),
        ],
      ),
    );
  }

  Widget _tabItem(String key, String label) {
    final active = _statusGroup == key;
    return Expanded(
      child: GestureDetector(
        onTap: () {
          setState(() => _statusGroup = key);
          _loadOrders();
        },
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 200),
          padding: const EdgeInsets.symmetric(vertical: 11),
          decoration: BoxDecoration(
            color: active ? AppColors.primary : Colors.transparent,
            borderRadius: BorderRadius.circular(999),
          ),
          child: Text(
            label,
            textAlign: TextAlign.center,
            style: TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w800,
              color: active ? Colors.white : AppColors.inkSecondary,
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildServiceChips() {
    return SizedBox(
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
                _loadOrders();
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
                  _loadOrders();
                },
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildOrderCard(OrderModel order) {
    final svc = AppServiceMeta.byCode(order.serviceType);
    return LayeredCard(
      onTap: () => widget.onSelectOrder(order),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                width: 44,
                height: 44,
                padding: const EdgeInsets.all(6),
                decoration: BoxDecoration(
                  color: svc.softBgColor,
                  borderRadius: BorderRadius.circular(14),
                ),
                child: Image.asset(svc.assetPath, fit: BoxFit.contain),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    FittedBox(
                      fit: BoxFit.scaleDown,
                      alignment: Alignment.centerLeft,
                      child: Text(
                        '#${order.resiNumber}',
                        maxLines: 1,
                        style: const TextStyle(
                          fontSize: 12.5,
                          fontWeight: FontWeight.w800,
                          color: AppColors.inkPrimary,
                        ).merge(AppFormat.tabular),
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      order.routeTitle,
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        fontSize: 12.5,
                        fontWeight: FontWeight.w600,
                        color: AppColors.inkSecondary,
                      ),
                    ),
                  ],
                ),
              ),
              StatusPill(status: order.status),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              ServiceBadgePill(serviceType: order.serviceType),
              Text(
                AppFormat.rupiah(order.grandTotalIdr),
                style: const TextStyle(
                  fontSize: 15,
                  fontWeight: FontWeight.w800,
                  color: AppColors.primaryDeep,
                ).merge(AppFormat.tabular),
              ),
            ],
          ),
          const SizedBox(height: 10),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                order.isOngoing && order.handoverPin != null
                    ? 'PIN Serah Terima: ${order.handoverPin}'
                    : order.paymentLabel,
                style: const TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w700,
                  color: AppColors.inkMuted,
                ).merge(AppFormat.tabular),
              ),
              Text(
                order.isOngoing
                    ? 'Lacak & PIN →'
                    : (order.status == 'selesai' && order.review == null
                        ? 'Beri Rating →'
                        : 'Lihat Detail →'),
                style: const TextStyle(
                  fontSize: 12.5,
                  fontWeight: FontWeight.w800,
                  color: AppColors.primary,
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildMeaningfulSummaryFooter() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Container(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            gradient: AppColors.cobaltGradient,
            borderRadius: BorderRadius.circular(20),
            boxShadow: AppColors.cardShadow,
          ),
          child: Row(
            children: [
              Container(
                width: 46,
                height: 46,
                decoration: BoxDecoration(
                  color: Colors.white.withValues(alpha: 0.16),
                  borderRadius: BorderRadius.circular(14),
                ),
                child: const Icon(
                  LucideIcons.barChart3,
                  color: Colors.white,
                  size: 22,
                ),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Aktivitas Pengiriman Bulan Ini',
                      style: TextStyle(
                        fontSize: 12.5,
                        fontWeight: FontWeight.w600,
                        color: Color(0xFFDBEAFE),
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      '$_monthlyOrders Total Order Dalam Kota',
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w800,
                        color: Colors.white,
                      ).merge(AppFormat.tabular),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 14),
        const Text(
          'Pesan Cepat Layanan',
          style: TextStyle(
            fontSize: 14.5,
            fontWeight: FontWeight.w800,
            color: AppColors.inkPrimary,
          ),
        ),
        const SizedBox(height: 8),
        Wrap(
          spacing: 8,
          runSpacing: 8,
          children: AppServiceMeta.all.map((s) {
            return ActionChip(
              avatar: Icon(s.icon, size: 15, color: s.accentColor),
              label: Text(
                s.label,
                style: const TextStyle(fontWeight: FontWeight.w700),
              ),
              backgroundColor: Colors.white,
              onPressed: () => widget.onCreateOrder(s.code),
            );
          }).toList(),
        ),
      ],
    );
  }
}
