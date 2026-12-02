import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../../domain/models/user_models.dart';
import '../../../domain/models/zone_models.dart';
import '../../widgets/antarkota_widgets.dart';
import 'home_address_picker.dart';
import 'home_sections.dart';

class CustomerHomeTab extends StatefulWidget {
  const CustomerHomeTab({
    super.key,
    required this.deps,
    required this.session,
    required this.onOpenWizard,
    required this.onTrackOrder,
    required this.onOpenProfileTab,
    required this.onManageAddresses,
  });

  final AppDependencies deps;
  final AuthSession session;
  final void Function(
    String serviceType, {
    String? merchantName,
    List<OrderItemModel>? prefilledItems,
    int? estimatedCost,
  }) onOpenWizard;
  final ValueChanged<OrderModel> onTrackOrder;
  final VoidCallback onOpenProfileTab;
  final VoidCallback onManageAddresses;

  @override
  State<CustomerHomeTab> createState() => _CustomerHomeTabState();
}

class _CustomerHomeTabState extends State<CustomerHomeTab> {
  final TextEditingController _quickTrackCtrl = TextEditingController();

  bool _loading = true;
  String? _error;
  List<CustomerAddressModel> _addresses = [];
  CustomerAddressModel? _selectedAddress;
  List<PromoCodeModel> _promos = [];
  OrderModel? _activeOrder;
  bool _searchingResi = false;
  bool _precached = false;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    if (!_precached) {
      _precached = true;
      for (final svc in AppServiceMeta.all) {
        precacheImage(AssetImage(svc.assetPath), context);
      }
      for (final asset in const [
        'assets/images/avatar-customer-default.png',
        'assets/images/merchant-warung-nusantara.png',
        'assets/images/merchant-kopi-kota.png',
        'assets/images/merchant-pasar-pagi.png',
        'assets/images/promo-banner-gift.png',
      ]) {
        precacheImage(AssetImage(asset), context);
      }
    }
  }

  @override
  void dispose() {
    _quickTrackCtrl.dispose();
    super.dispose();
  }

  Future<void> _loadData() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final results = await Future.wait([
        widget.deps.customer.fetchAddresses(),
        widget.deps.publicRepo.fetchActivePromos(),
        widget.deps.customer.fetchOrders(statusGroup: 'ongoing'),
      ]);
      if (!mounted) return;
      final addrs = results[0] as List<CustomerAddressModel>;
      final promos = results[1] as List<PromoCodeModel>;
      final orderRes = results[2] as dynamic;
      final ongoing = orderRes.orders as List<OrderModel>;

      setState(() {
        _addresses = addrs;
        _selectedAddress = addrs.isNotEmpty
            ? addrs.firstWhere((a) => a.isDefault, orElse: () => addrs.first)
            : null;
        _promos = promos;
        _activeOrder = ongoing.isNotEmpty ? ongoing.first : null;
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
        _error = 'Gagal memuat beranda: $e';
        _loading = false;
      });
    }
  }

  Future<void> _quickTrackResi() async {
    final resi = _quickTrackCtrl.text.trim().toUpperCase();
    if (resi.isEmpty) {
      showAppSnackBar(
        context,
        'Masukkan nomor resi (contoh: AK-20261202-0001).',
        isError: true,
      );
      return;
    }
    setState(() => _searchingResi = true);
    try {
      final order = await widget.deps.publicRepo.trackResi(resi);
      if (!mounted) return;
      setState(() => _searchingResi = false);
      widget.onTrackOrder(order);
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() => _searchingResi = false);
      showAppSnackBar(context, e.message, isError: true);
    } catch (e) {
      if (!mounted) return;
      setState(() => _searchingResi = false);
      showAppSnackBar(context, 'Gagal melacak resi: $e', isError: true);
    }
  }

  void _openAddressPicker() {
    showHomeAddressPicker(
      context,
      addresses: _addresses,
      selectedAddress: _selectedAddress,
      onSelected: (addr) => setState(() => _selectedAddress = addr),
      onManageAddresses: widget.onManageAddresses,
    );
  }

  @override
  Widget build(BuildContext context) {
    return RefreshIndicator(
      onRefresh: _loadData,
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            HomeCurvedHeader(
              firstName: widget.session.user.firstName,
              selectedAddress: _selectedAddress,
              onTapAvatar: widget.onOpenProfileTab,
              onTapAddress: _openAddressPicker,
            ),
            Padding(
              padding: const EdgeInsets.fromLTRB(18, 16, 18, 28),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  _buildQuickTrackBar(),
                  if (_error != null) ...[
                    const SizedBox(height: 14),
                    ErrorBanner(message: _error!, onRetry: _loadData),
                  ],
                  if (_loading) ...[
                    const SizedBox(height: 18),
                    const ShimmerLoadingList(itemCount: 2),
                  ] else ...[
                    const SizedBox(height: 18),
                    _buildServicesSection(),
                    if (_activeOrder != null) ...[
                      const SizedBox(height: 18),
                      _buildActiveOrderCard(_activeOrder!),
                    ],
                    const SizedBox(height: 20),
                    HomeMerchantsAndPromo(
                      promo: _promos.isNotEmpty ? _promos.first : null,
                      onSelectMerchant: widget.onOpenWizard,
                    ),
                  ],
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildQuickTrackBar() {
    return LayeredCard(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
      radius: 999,
      child: Row(
        children: [
          const SizedBox(width: 4),
          const Icon(LucideIcons.search, size: 18, color: AppColors.inkMuted),
          const SizedBox(width: 10),
          Expanded(
            child: TextField(
              controller: _quickTrackCtrl,
              textInputAction: TextInputAction.search,
              onSubmitted: (_) => _quickTrackResi(),
              decoration: const InputDecoration(
                hintText: 'Lacak cepat resi (mis. AK-20261202-0001)',
                filled: false,
                border: InputBorder.none,
                enabledBorder: InputBorder.none,
                focusedBorder: InputBorder.none,
                contentPadding: EdgeInsets.symmetric(vertical: 10),
                isDense: true,
              ),
            ),
          ),
          const SizedBox(width: 6),
          SizedBox(
            height: 38,
            child: ElevatedButton(
              onPressed: _searchingResi ? null : _quickTrackResi,
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.secondary,
                minimumSize: const Size(74, 38),
                padding: const EdgeInsets.symmetric(horizontal: 14),
              ),
              child: _searchingResi
                  ? const SizedBox(
                      width: 14,
                      height: 14,
                      child: CircularProgressIndicator(
                        strokeWidth: 2,
                        color: Colors.white,
                      ),
                    )
                  : const Text(
                      'Lacak',
                      style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w800),
                    ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildServicesSection() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            const Text(
              '5 Layanan AntarKota',
              style: TextStyle(
                fontSize: 17,
                fontWeight: FontWeight.w800,
                color: AppColors.inkPrimary,
              ),
            ),
            TextButton(
              onPressed: () => widget.onOpenWizard('makanan'),
              child: const Text(
                'Pesan Sekarang →',
                style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w700),
              ),
            ),
          ],
        ),
        const SizedBox(height: 10),
        Row(
          children: List.generate(AppServiceMeta.all.length, (index) {
            final svc = AppServiceMeta.all[index];
            return Expanded(
              child: Padding(
                padding: EdgeInsets.only(
                  right: index < AppServiceMeta.all.length - 1 ? 7 : 0,
                ),
                child: LayeredCard(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 4,
                    vertical: 10,
                  ),
                  radius: 16,
                  onTap: () => widget.onOpenWizard(svc.code),
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Container(
                        width: 44,
                        height: 44,
                        padding: const EdgeInsets.all(4),
                        decoration: BoxDecoration(
                          color: svc.softBgColor,
                          borderRadius: BorderRadius.circular(13),
                        ),
                        child: Image.asset(
                          svc.assetPath,
                          fit: BoxFit.contain,
                          cacheWidth: 160,
                          gaplessPlayback: true,
                        ),
                      ),
                      const SizedBox(height: 7),
                      FittedBox(
                        fit: BoxFit.scaleDown,
                        child: Text(
                          svc.label,
                          maxLines: 1,
                          style: const TextStyle(
                            fontSize: 11.5,
                            fontWeight: FontWeight.w800,
                            color: AppColors.inkPrimary,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            );
          }),
        ),
      ],
    );
  }

  Widget _buildActiveOrderCard(OrderModel order) {
    final step = AppStatusMeta.byStatus(order.status).stepIndex.clamp(0, 4);
    return LayeredCard(
      color: AppColors.primarySoft,
      padding: const EdgeInsets.all(16),
      onTap: () => widget.onTrackOrder(order),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              const Icon(LucideIcons.navigation, size: 17, color: AppColors.primary),
              const SizedBox(width: 7),
              const Expanded(
                child: FittedBox(
                  fit: BoxFit.scaleDown,
                  alignment: Alignment.centerLeft,
                  child: Text(
                    'Order Berjalan',
                    maxLines: 1,
                    softWrap: false,
                    style: TextStyle(
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                      color: AppColors.primary,
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 8),
              StatusPill(status: order.status),
            ],
          ),
          const SizedBox(height: 6),
          Text(
            '#${order.resiNumber}',
            style: const TextStyle(
              fontSize: 15,
              fontWeight: FontWeight.w800,
              color: AppColors.primaryDeep,
              letterSpacing: 0.2,
            ).merge(AppFormat.tabular),
          ),
          const SizedBox(height: 8),
          Text(
            '${order.serviceLabel} • ${order.routeTitle}',
            style: const TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w700,
              color: AppColors.inkPrimary,
            ),
          ),
          const SizedBox(height: 10),
          Row(
            children: List.generate(4, (i) {
              final active = i <= step;
              return Expanded(
                child: Container(
                  margin: EdgeInsets.only(right: i < 3 ? 6 : 0),
                  height: 6,
                  decoration: BoxDecoration(
                    color: active ? AppColors.primary : Colors.white,
                    borderRadius: BorderRadius.circular(999),
                  ),
                ),
              );
            }),
          ),
          const SizedBox(height: 10),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Expanded(
                child: Text(
                  order.handoverPin != null
                      ? 'PIN Serah Terima: ${order.handoverPin}'
                      : 'Ketuk untuk lihat detail perjalanan',
                  style: const TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w700,
                    color: AppColors.primary,
                  ).merge(AppFormat.tabular),
                ),
              ),
              const SizedBox(width: 8),
              const Text(
                'Lacak Live →',
                style: TextStyle(
                  fontSize: 12.5,
                  fontWeight: FontWeight.w800,
                  color: AppColors.secondaryDeep,
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }
}
