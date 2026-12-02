import 'package:flutter/material.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../core/image_picker_service.dart';
import '../../../domain/models/order_models.dart';
import '../../../domain/models/user_models.dart';
import '../../widgets/antarkota_widgets.dart';
import '../../widgets/order_chat_sheet.dart';
import 'courier_active_order_body.dart';

class CourierActiveTab extends StatefulWidget {
  const CourierActiveTab({
    super.key,
    required this.deps,
    required this.session,
    required this.onGoPool,
    required this.onOrderCompleted,
  });

  final AppDependencies deps;
  final AuthSession session;
  final VoidCallback onGoPool;
  final VoidCallback onOrderCompleted;

  @override
  State<CourierActiveTab> createState() => _CourierActiveTabState();
}

class _CourierActiveTabState extends State<CourierActiveTab> {
  final _pinCtrl = TextEditingController();
  bool _loading = true;
  bool _submitting = false;
  String? _error;
  List<OrderModel> _activeOrders = [];
  int _selectedIdx = 0;
  PickedImageFile? _pickedPhoto;

  @override
  void initState() {
    super.initState();
    _loadActive();
  }

  @override
  void dispose() {
    _pinCtrl.dispose();
    super.dispose();
  }

  Future<void> _loadActive() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final list = await widget.deps.courier.fetchOrders(statusGroup: 'active');
      if (!mounted) return;
      setState(() {
        _activeOrders = list;
        if (_selectedIdx >= _activeOrders.length) _selectedIdx = 0;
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
        _error = 'Gagal memuat order aktif: $e';
        _loading = false;
      });
    }
  }

  Future<void> _pickProof() async {
    try {
      final picked = await ImagePickerService.pickImage();
      if (picked != null && mounted) {
        setState(() => _pickedPhoto = picked);
        showAppSnackBar(
          context,
          'Foto bukti "${picked.fileName}" siap diunggah.',
        );
      }
    } catch (e) {
      if (!mounted) return;
      showAppSnackBar(context, 'Gagal memilih foto: $e', isError: true);
    }
  }

  Future<void> _advancePickup(OrderModel order) async {
    setState(() {
      _submitting = true;
      _error = null;
    });
    try {
      await widget.deps.courier.markPickup(order.id, photo: _pickedPhoto);
      if (!mounted) return;
      setState(() {
        _pickedPhoto = null;
        _submitting = false;
      });
      showAppSnackBar(context, 'Status diperbarui ke Belanja / Diambil!');
      await _loadActive();
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() {
        _submitting = false;
        _error = e.message;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _submitting = false;
        _error = 'Gagal memperbarui status: $e';
      });
    }
  }

  Future<void> _advanceTransit(OrderModel order) async {
    setState(() {
      _submitting = true;
      _error = null;
    });
    try {
      await widget.deps.courier.markInTransit(order.id);
      if (!mounted) return;
      setState(() => _submitting = false);
      showAppSnackBar(context, 'Dalam perjalanan mengantar ke penerima!');
      await _loadActive();
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() {
        _submitting = false;
        _error = e.message;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _submitting = false;
        _error = 'Gagal memulai pengantaran: $e';
      });
    }
  }

  Future<void> _completeWithPin(OrderModel order) async {
    final pin = _pinCtrl.text.trim();
    if (pin.length != 4) {
      setState(() => _error = 'Masukkan PIN 4-digit dari penerima.');
      return;
    }
    setState(() {
      _submitting = true;
      _error = null;
    });
    try {
      await widget.deps.courier.completeOrder(
        order.id,
        handoverPin: pin,
        deliveryPhoto: _pickedPhoto,
      );
      if (!mounted) return;
      _pinCtrl.clear();
      setState(() {
        _pickedPhoto = null;
        _submitting = false;
      });
      showAppSnackBar(context, 'Order selesai! Komisi & dompet diperbarui.');
      widget.onOrderCompleted();
      await _loadActive();
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() {
        _submitting = false;
        _error = e.message;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _submitting = false;
        _error = 'Gagal memverifikasi PIN: $e';
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.canvas,
      body: SafeArea(
        child: RefreshIndicator(
          onRefresh: _loadActive,
          child: SingleChildScrollView(
            physics: const AlwaysScrollableScrollPhysics(),
            padding: const EdgeInsets.fromLTRB(18, 16, 18, 28),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Order Aktif Saya',
                  style: TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.w800,
                    color: AppColors.inkPrimary,
                  ),
                ),
                const SizedBox(height: 12),
                if (_error != null) ...[
                  ErrorBanner(message: _error!, onRetry: _loadActive),
                  const SizedBox(height: 12),
                ],
                if (_loading)
                  const ShimmerLoadingList(itemCount: 3)
                else if (_activeOrders.isEmpty)
                  _buildRichEmptyState()
                else
                  CourierActiveOrderBody(
                    orders: _activeOrders,
                    selectedIdx: _selectedIdx,
                    onSelectOrder: (idx) => setState(() {
                      _selectedIdx = idx;
                      _pickedPhoto = null;
                    }),
                    pickedPhoto: _pickedPhoto,
                    submitting: _submitting,
                    pinCtrl: _pinCtrl,
                    onChat: () {
                      final o = _activeOrders[_selectedIdx];
                      Navigator.of(context).push(
                        MaterialPageRoute<void>(
                          builder: (_) => OrderChatScreen(
                            deps: widget.deps,
                            orderId: o.id,
                            resiNumber: o.resiNumber,
                            counterpartName: o.customer?.name ?? 'Pelanggan',
                            currentUserId: widget.session.user.id,
                          ),
                        ),
                      );
                    },
                    onPickProof: _pickProof,
                    onAdvancePickup: () =>
                        _advancePickup(_activeOrders[_selectedIdx]),
                    onAdvanceTransit: () =>
                        _advanceTransit(_activeOrders[_selectedIdx]),
                    onCompleteWithPin: () =>
                        _completeWithPin(_activeOrders[_selectedIdx]),
                  ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildRichEmptyState() {
    final stats = widget.session.stats;
    final profile = widget.session.courierProfile;
    return Column(
      children: [
        EmptyStateCard(
          title: 'Belum Ada Pengantaran Aktif',
          subtitle:
              'Buka Bursa Order Kota untuk mengambil pesanan Makanan, Minuman, Pasar, Paket, atau Barang.',
          ctaLabel: 'Cari Order di Bursa',
          onCtaPressed: widget.onGoPool,
        ),
        const SizedBox(height: 16),
        Container(
          padding: const EdgeInsets.all(18),
          decoration: BoxDecoration(
            gradient: AppColors.cobaltGradient,
            borderRadius: BorderRadius.circular(22),
            boxShadow: AppColors.cardShadow,
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Ringkasan Performa Hari Ini',
                style: TextStyle(
                  fontSize: 14.5,
                  fontWeight: FontWeight.w800,
                  color: Colors.white,
                ),
              ),
              const SizedBox(height: 12),
              Row(
                children: [
                  Expanded(
                    child: _perfTile(
                      'Selesai Hari Ini',
                      '${stats.todayCompleted}',
                    ),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: _perfTile(
                      'Pendapatan',
                      AppFormat.rupiah(stats.todayEarningIdr),
                    ),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: _perfTile(
                      'Status',
                      (profile?.isOnline ?? false) ? 'Online' : 'Offline',
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _perfTile(String label, String val) {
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
              fontSize: 10.5,
              fontWeight: FontWeight.w600,
              color: Color(0xFFDBEAFE),
            ),
          ),
          const SizedBox(height: 3),
          Text(
            val,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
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
}
