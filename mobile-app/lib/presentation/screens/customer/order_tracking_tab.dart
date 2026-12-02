import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../../domain/models/user_models.dart';
import '../../widgets/antarkota_widgets.dart';
import '../../widgets/city_route_map.dart';
import '../../widgets/order_chat_sheet.dart';
import 'tracking_review_card.dart';
import 'tracking_stepper_and_cards.dart';

class OrderTrackingScreen extends StatefulWidget {
  const OrderTrackingScreen({
    super.key,
    required this.deps,
    required this.session,
    this.initialOrder,
    this.showBackButton = true,
    this.onCreateOrder,
  });

  final AppDependencies deps;
  final AuthSession session;
  final OrderModel? initialOrder;
  final bool showBackButton;
  final VoidCallback? onCreateOrder;

  @override
  State<OrderTrackingScreen> createState() => _OrderTrackingScreenState();
}

class _OrderTrackingScreenState extends State<OrderTrackingScreen> {
  final _reviewCommentCtrl = TextEditingController();
  OrderModel? _order;
  bool _loading = true;
  bool _actionLoading = false;
  String? _error;
  int _selectedRating = 5;

  @override
  void initState() {
    super.initState();
    _order = widget.initialOrder;
    _refreshOrder();
  }

  @override
  void didUpdateWidget(covariant OrderTrackingScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (widget.initialOrder != null &&
        widget.initialOrder!.id != oldWidget.initialOrder?.id) {
      _order = widget.initialOrder;
      _refreshOrder();
    }
  }

  @override
  void dispose() {
    _reviewCommentCtrl.dispose();
    super.dispose();
  }

  Future<void> _refreshOrder() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      if (_order != null && _order!.id > 0) {
        final detail =
            await widget.deps.customer.fetchOrderDetail(_order!.id);
        if (!mounted) return;
        setState(() {
          _order = detail;
          _loading = false;
        });
        return;
      }

      if (_order != null && _order!.resiNumber.isNotEmpty) {
        final tracked =
            await widget.deps.publicRepo.trackResi(_order!.resiNumber);
        if (!mounted) return;
        setState(() {
          _order = tracked;
          _loading = false;
        });
        return;
      }

      final res =
          await widget.deps.customer.fetchOrders(statusGroup: 'ongoing');
      if (!mounted) return;
      if (res.orders.isNotEmpty) {
        setState(() {
          _order = res.orders.first;
          _loading = false;
        });
      } else {
        final past =
            await widget.deps.customer.fetchOrders(statusGroup: 'past');
        if (!mounted) return;
        setState(() {
          _order = past.orders.isNotEmpty ? past.orders.first : null;
          _loading = false;
        });
      }
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.message;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = 'Gagal memuat pelacakan: $e';
        _loading = false;
      });
    }
  }

  Future<void> _cancelOrder() async {
    if (_order == null || _actionLoading) return;
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Batalkan Pesanan?'),
        content: Text(
          'Pesanan #${_order!.resiNumber} akan dibatalkan dan kuota promo (jika ada) akan dikembalikan.',
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(ctx).pop(false),
            child: const Text('Tidak'),
          ),
          ElevatedButton(
            onPressed: () => Navigator.of(ctx).pop(true),
            style: ElevatedButton.styleFrom(
              backgroundColor: AppColors.danger,
              minimumSize: const Size(110, 42),
            ),
            child: const Text('Ya, Batalkan'),
          ),
        ],
      ),
    );
    if (confirmed != true) return;

    setState(() => _actionLoading = true);
    try {
      final updated = await widget.deps.customer.cancelOrder(_order!.id);
      if (!mounted) return;
      setState(() {
        _order = updated;
        _actionLoading = false;
      });
      showAppSnackBar(context, 'Pesanan berhasil dibatalkan.');
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() => _actionLoading = false);
      showAppSnackBar(context, e.message, isError: true);
    } catch (e) {
      if (!mounted) return;
      setState(() => _actionLoading = false);
      showAppSnackBar(context, 'Gagal membatalkan pesanan: $e', isError: true);
    }
  }

  Future<void> _submitReview() async {
    if (_order == null || _actionLoading) return;
    setState(() => _actionLoading = true);
    try {
      await widget.deps.customer.submitReview(
        _order!.id,
        rating: _selectedRating,
        comment: _reviewCommentCtrl.text,
      );
      if (!mounted) return;
      showAppSnackBar(context, 'Terima kasih atas rating Anda!');
      await _refreshOrder();
    } on ApiException catch (e) {
      if (!mounted) return;
      showAppSnackBar(context, e.message, isError: true);
    } catch (e) {
      if (!mounted) return;
      showAppSnackBar(context, 'Gagal mengirim ulasan: $e', isError: true);
    } finally {
      if (mounted) setState(() => _actionLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final content = _loading && _order == null
        ? const Padding(
            padding: EdgeInsets.all(16),
            child: ShimmerLoadingList(itemCount: 3),
          )
        : _order == null
            ? Padding(
                padding: const EdgeInsets.all(18),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    EmptyStateCard(
                      title: 'Belum Ada Pesanan Untuk Dilacak',
                      subtitle:
                          'Buat pesanan baru untuk memantau perjalanan kurir secara live dan mendapatkan PIN 4-digit serah terima.',
                      ctaLabel: 'Pesan Sekarang',
                      onCtaPressed: widget.onCreateOrder,
                    ),
                  ],
                ),
              )
            : _buildTrackingBody(_order!);

    return Scaffold(
      backgroundColor: AppColors.canvas,
      body: SafeArea(child: content),
    );
  }

  Widget _buildTrackingBody(OrderModel order) {
    return RefreshIndicator(
      onRefresh: _refreshOrder,
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        child: Column(
          children: [
            SizedBox(
              height: 270,
              child: Stack(
                children: [
                  Positioned.fill(
                    child: InteractiveCityRouteMap(
                      originLabel: order.originZone?.name ?? 'Asal',
                      destinationLabel:
                          order.destinationZone?.name ?? 'Tujuan',
                      status: order.status,
                      distanceKm: order.distanceKm,
                    ),
                  ),
                  Positioned(
                    top: 14,
                    left: 14,
                    child: Row(
                      children: [
                        if (widget.showBackButton)
                          _circleOverlayButton(
                            icon: LucideIcons.arrowLeft,
                            onTap: () => Navigator.of(context).pop(),
                          ),
                        if (widget.showBackButton) const SizedBox(width: 8),
                        _circleOverlayButton(
                          icon: LucideIcons.refreshCw,
                          onTap: _refreshOrder,
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
            Transform.translate(
              offset: const Offset(0, -24),
              child: Container(
                width: double.infinity,
                decoration: const BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.vertical(top: Radius.circular(32)),
                  boxShadow: AppColors.floatingShadow,
                ),
                padding: const EdgeInsets.fromLTRB(20, 12, 20, 28),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Center(
                      child: Container(
                        width: 44,
                        height: 4.5,
                        decoration: BoxDecoration(
                          color: const Color(0xFFCBD5E1),
                          borderRadius: BorderRadius.circular(999),
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),
                    if (_error != null) ...[
                      ErrorBanner(message: _error!, onRetry: _refreshOrder),
                      const SizedBox(height: 14),
                    ],
                    Row(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                'Order #${order.resiNumber}',
                                style: const TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.w800,
                                  color: AppColors.inkPrimary,
                                ).merge(AppFormat.tabular),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                '${order.serviceLabel} • ${order.statusLabel}',
                                style: const TextStyle(
                                  fontSize: 13.5,
                                  fontWeight: FontWeight.w700,
                                  color: AppColors.primary,
                                ),
                              ),
                            ],
                          ),
                        ),
                        Column(
                          crossAxisAlignment: CrossAxisAlignment.end,
                          children: [
                            const Text(
                              'Estimasi Tiba',
                              style: TextStyle(
                                fontSize: 11,
                                fontWeight: FontWeight.w600,
                                color: AppColors.inkMuted,
                              ),
                            ),
                            const SizedBox(height: 4),
                            Container(
                              padding: const EdgeInsets.symmetric(
                                horizontal: 12,
                                vertical: 6,
                              ),
                              decoration: BoxDecoration(
                                color: AppColors.secondarySoft,
                                borderRadius: BorderRadius.circular(999),
                              ),
                              child: Text(
                                order.status == 'selesai'
                                    ? 'Tiba'
                                    : '${order.etaMinutes} mnt',
                                style: const TextStyle(
                                  fontSize: 13,
                                  fontWeight: FontWeight.w800,
                                  color: AppColors.secondaryDeep,
                                ).merge(AppFormat.tabular),
                              ),
                            ),
                          ],
                        ),
                      ],
                    ),
                    const SizedBox(height: 18),
                    TrackingStepperAndCards(
                      order: order,
                      onChatCourier: () {
                        if (order.courier == null) return;
                        Navigator.of(context).push(
                          MaterialPageRoute<void>(
                            builder: (_) => OrderChatScreen(
                              deps: widget.deps,
                              orderId: order.id,
                              resiNumber: order.resiNumber,
                              counterpartName: order.courier!.name,
                              currentUserId: widget.session.user.id,
                            ),
                          ),
                        );
                      },
                    ),
                    if (order.status == 'menunggu_kurir' && order.id > 0) ...[
                      const SizedBox(height: 16),
                      SizedBox(
                        width: double.infinity,
                        height: 48,
                        child: OutlinedButton.icon(
                          onPressed: _actionLoading ? null : _cancelOrder,
                          style: OutlinedButton.styleFrom(
                            foregroundColor: AppColors.danger,
                            side: const BorderSide(color: Color(0xFFFECACA)),
                          ),
                          icon: const Icon(LucideIcons.circleX, size: 17),
                          label: const Text('Batalkan Pesanan'),
                        ),
                      ),
                    ],
                    if (order.status == 'selesai' &&
                        order.id > 0 &&
                        order.review == null) ...[
                      const SizedBox(height: 16),
                      TrackingReviewFormCard(
                        selectedRating: _selectedRating,
                        onRatingChanged: (s) =>
                            setState(() => _selectedRating = s),
                        commentCtrl: _reviewCommentCtrl,
                        loading: _actionLoading,
                        onSubmit: _submitReview,
                      ),
                    ] else if (order.review != null) ...[
                      const SizedBox(height: 16),
                      TrackingExistingReviewCard(review: order.review!),
                    ],
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _circleOverlayButton({
    required IconData icon,
    required VoidCallback onTap,
  }) {
    return Material(
      color: Colors.white.withValues(alpha: 0.94),
      shape: const CircleBorder(),
      elevation: 4,
      child: InkWell(
        onTap: onTap,
        customBorder: const CircleBorder(),
        child: SizedBox(
          width: 42,
          height: 42,
          child: Icon(icon, size: 19, color: AppColors.inkPrimary),
        ),
      ),
    );
  }
}
