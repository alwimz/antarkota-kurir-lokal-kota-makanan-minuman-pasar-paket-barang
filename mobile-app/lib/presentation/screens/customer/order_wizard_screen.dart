import 'package:flutter/material.dart';
import 'package:uuid/uuid.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../../domain/models/user_models.dart';
import '../../../domain/models/zone_models.dart';
import '../../widgets/antarkota_widgets.dart';
import 'wizard_chrome.dart';
import 'wizard_step_addresses.dart';
import 'wizard_step_details.dart';
import 'wizard_step_summary.dart';

class OrderWizardScreen extends StatefulWidget {
  const OrderWizardScreen({
    super.key,
    required this.deps,
    required this.session,
    required this.initialServiceType,
    this.initialMerchantName,
    this.initialItems,
    this.initialEstimatedCost,
    required this.onOrderCreated,
  });

  final AppDependencies deps;
  final AuthSession session;
  final String initialServiceType;
  final String? initialMerchantName;
  final List<OrderItemModel>? initialItems;
  final int? initialEstimatedCost;
  final ValueChanged<OrderModel> onOrderCreated;

  @override
  State<OrderWizardScreen> createState() => _OrderWizardScreenState();
}

class _OrderWizardScreenState extends State<OrderWizardScreen> {
  final _pickupAddrCtrl = TextEditingController();
  final _pickupNameCtrl = TextEditingController();
  final _pickupPhoneCtrl = TextEditingController();
  final _dropoffAddrCtrl = TextEditingController();
  final _recipientNameCtrl = TextEditingController();
  final _recipientPhoneCtrl = TextEditingController();
  final _merchantCtrl = TextEditingController();
  final _talanganCtrl = TextEditingController();
  final _packageDescCtrl = TextEditingController();
  final _notesCtrl = TextEditingController();
  final _promoCtrl = TextEditingController();

  late String _serviceType;
  int _step = 0;
  bool _loadingInit = true;
  bool _quoting = false;
  bool _submitting = false;
  String? _error;

  List<ZoneModel> _zones = [];
  List<CustomerAddressModel> _addresses = [];
  int? _originZoneId;
  int? _destZoneId;

  double _weightKg = 1.0;
  bool _isFragile = false;
  String _paymentMethod = 'cod_penerima';
  final List<WizardDraftItem> _items = [];
  OrderQuoteModel? _quote;
  final String _idempotencyKey = const Uuid().v4();

  bool get _usesTalangan =>
      _serviceType == 'makanan' ||
      _serviceType == 'minuman' ||
      _serviceType == 'pasar';

  @override
  void initState() {
    super.initState();
    _serviceType = widget.initialServiceType;
    _merchantCtrl.text = widget.initialMerchantName ?? '';
    if (widget.initialEstimatedCost != null && widget.initialEstimatedCost! > 0) {
      _talanganCtrl.text = widget.initialEstimatedCost.toString();
    }
    if (widget.initialItems != null && widget.initialItems!.isNotEmpty) {
      for (final item in widget.initialItems!) {
        _items.add(
          WizardDraftItem(
            name: item.itemName,
            qty: item.qty,
            notes: item.notes ?? '',
            price: item.estimatedPriceIdr,
          ),
        );
      }
    } else {
      _items.add(WizardDraftItem(name: '', qty: 1, notes: '', price: 0));
    }
    _pickupNameCtrl.text =
        widget.initialMerchantName ?? widget.session.user.name;
    _pickupPhoneCtrl.text = widget.session.user.phone;
    _recipientNameCtrl.text = widget.session.user.name;
    _recipientPhoneCtrl.text = widget.session.user.phone;
    _loadInitialData();
  }

  @override
  void dispose() {
    _pickupAddrCtrl.dispose();
    _pickupNameCtrl.dispose();
    _pickupPhoneCtrl.dispose();
    _dropoffAddrCtrl.dispose();
    _recipientNameCtrl.dispose();
    _recipientPhoneCtrl.dispose();
    _merchantCtrl.dispose();
    _talanganCtrl.dispose();
    _packageDescCtrl.dispose();
    _notesCtrl.dispose();
    _promoCtrl.dispose();
    for (final i in _items) {
      i.dispose();
    }
    super.dispose();
  }

  Future<void> _loadInitialData() async {
    setState(() {
      _loadingInit = true;
      _error = null;
    });
    try {
      final results = await Future.wait([
        widget.deps.publicRepo.fetchZones(),
        widget.deps.customer.fetchAddresses(),
      ]);
      if (!mounted) return;
      final zones = results[0] as List<ZoneModel>;
      final addrs = results[1] as List<CustomerAddressModel>;

      setState(() {
        _zones = zones;
        _addresses = addrs;
        if (zones.isNotEmpty) {
          _originZoneId = zones.first.id;
          _destZoneId = zones.length > 1 ? zones[1].id : zones.first.id;
        }
        if (addrs.isNotEmpty) {
          final def = addrs.firstWhere(
            (a) => a.isDefault,
            orElse: () => addrs.first,
          );
          _applyAddressToDropoff(def);
        }
        _loadingInit = false;
      });
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.message;
        _loadingInit = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = 'Gagal memuat zona & alamat: $e';
        _loadingInit = false;
      });
    }
  }

  void _applyAddressToPickup(CustomerAddressModel addr) {
    setState(() {
      _originZoneId = addr.zoneId;
      _pickupAddrCtrl.text = addr.fullAddress;
      _pickupNameCtrl.text = addr.recipientName;
      _pickupPhoneCtrl.text = addr.recipientPhone;
    });
  }

  void _applyAddressToDropoff(CustomerAddressModel addr) {
    setState(() {
      _destZoneId = addr.zoneId;
      _dropoffAddrCtrl.text = addr.fullAddress;
      _recipientNameCtrl.text = addr.recipientName;
      _recipientPhoneCtrl.text = addr.recipientPhone;
    });
  }

  int _computedTalangan() {
    final direct =
        int.tryParse(_talanganCtrl.text.replaceAll('.', '').trim()) ?? 0;
    if (direct > 0) return direct;
    var sum = 0;
    for (final item in _items) {
      final qty = int.tryParse(item.qtyCtrl.text.trim()) ?? 1;
      final p = int.tryParse(item.priceCtrl.text.trim()) ?? 0;
      sum += qty * p;
    }
    return sum;
  }

  Future<void> _fetchQuote() async {
    if (_originZoneId == null || _destZoneId == null) return;
    setState(() {
      _quoting = true;
      _error = null;
    });
    try {
      final quote = await widget.deps.publicRepo.quoteOrder(
        serviceType: _serviceType,
        originZoneId: _originZoneId!,
        destinationZoneId: _destZoneId!,
        weightKg: _weightKg,
        estimatedItemCostIdr: _usesTalangan ? _computedTalangan() : 0,
        promoCode: _promoCtrl.text,
      );
      if (!mounted) return;
      setState(() {
        _quote = quote;
        _quoting = false;
      });
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.message;
        _quoting = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = 'Gagal menghitung ongkir: $e';
        _quoting = false;
      });
    }
  }

  bool _validateCurrentStep() {
    String? err;
    if (_step == 0) {
      err = validateWizardAddressesStep(
        originZoneId: _originZoneId,
        destZoneId: _destZoneId,
        pickupAddr: _pickupAddrCtrl.text,
        dropoffAddr: _dropoffAddrCtrl.text,
        pickupName: _pickupNameCtrl.text,
        pickupPhone: _pickupPhoneCtrl.text,
        recipientName: _recipientNameCtrl.text,
        recipientPhone: _recipientPhoneCtrl.text,
      );
    } else if (_step == 1) {
      if (_usesTalangan &&
          _items.every((i) => i.nameCtrl.text.trim().isEmpty)) {
        err = 'Tambahkan minimal 1 item pesanan/belanja.';
      } else if (!_usesTalangan && _packageDescCtrl.text.trim().length < 3) {
        err = 'Isi deskripsi paket/barang minimal 3 karakter.';
      }
    }
    setState(() => _error = err);
    return err == null;
  }

  Future<void> _goNextStep() async {
    if (!_validateCurrentStep()) return;
    if (_step == 1) {
      setState(() => _step = 2);
      await _fetchQuote();
    } else {
      setState(() => _step += 1);
    }
  }

  Future<void> _submitOrder() async {
    if (_submitting || _originZoneId == null || _destZoneId == null) return;
    setState(() {
      _submitting = true;
      _error = null;
    });

    try {
      final itemsPayload = _usesTalangan
          ? _items
              .where((i) => i.nameCtrl.text.trim().isNotEmpty)
              .map(
                (i) => OrderItemModel(
                  itemName: i.nameCtrl.text.trim(),
                  qty: int.tryParse(i.qtyCtrl.text.trim()) ?? 1,
                  notes: i.notesCtrl.text.trim(),
                  estimatedPriceIdr: int.tryParse(i.priceCtrl.text.trim()) ?? 0,
                ),
              )
              .toList()
          : <OrderItemModel>[];

      final created = await widget.deps.customer.createOrder(
        idempotencyKey: _idempotencyKey,
        serviceType: _serviceType,
        paymentMethod: _paymentMethod,
        originZoneId: _originZoneId!,
        destinationZoneId: _destZoneId!,
        pickupAddress: _pickupAddrCtrl.text,
        pickupContactName: _pickupNameCtrl.text,
        pickupContactPhone: _pickupPhoneCtrl.text,
        dropoffAddress: _dropoffAddrCtrl.text,
        recipientName: _recipientNameCtrl.text,
        recipientPhone: _recipientPhoneCtrl.text,
        merchantName: _merchantCtrl.text,
        packageDescription: _packageDescCtrl.text,
        isFragile: _isFragile,
        estimatedWeightKg: _weightKg,
        estimatedItemCostIdr: _usesTalangan ? _computedTalangan() : 0,
        promoCode: _promoCtrl.text,
        customerNotes: _notesCtrl.text,
        items: itemsPayload,
      );

      if (!mounted) return;
      setState(() => _submitting = false);
      showAppSnackBar(
        context,
        'Order #${created.resiNumber} berhasil dibuat! Mencari kurir...',
      );
      widget.onOrderCreated(created);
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
        _error = 'Gagal membuat pesanan: $e';
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final svcMeta = AppServiceMeta.byCode(_serviceType);

    return Scaffold(
      backgroundColor: AppColors.canvas,
      appBar: AppBar(
        backgroundColor: Colors.white,
        title: Text('Pesan Layanan ${svcMeta.label}'),
      ),
      body: SafeArea(
        child: _loadingInit
            ? const Padding(
                padding: EdgeInsets.all(16),
                child: ShimmerLoadingList(itemCount: 3),
              )
            : Column(
                children: [
                  WizardStepHeader(currentStep: _step),
                  Expanded(
                    child: SingleChildScrollView(
                      padding: const EdgeInsets.fromLTRB(16, 14, 16, 24),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.stretch,
                        children: [
                          if (_error != null) ...[
                            ErrorBanner(message: _error!),
                            const SizedBox(height: 12),
                          ],
                          if (_step == 0)
                            WizardStepAddresses(
                              serviceType: _serviceType,
                              onServiceChanged: (v) =>
                                  setState(() => _serviceType = v),
                              zones: _zones,
                              addresses: _addresses,
                              originZoneId: _originZoneId,
                              destZoneId: _destZoneId,
                              onOriginZoneChanged: (v) =>
                                  setState(() => _originZoneId = v),
                              onDestZoneChanged: (v) =>
                                  setState(() => _destZoneId = v),
                              pickupAddrCtrl: _pickupAddrCtrl,
                              pickupNameCtrl: _pickupNameCtrl,
                              pickupPhoneCtrl: _pickupPhoneCtrl,
                              dropoffAddrCtrl: _dropoffAddrCtrl,
                              recipientNameCtrl: _recipientNameCtrl,
                              recipientPhoneCtrl: _recipientPhoneCtrl,
                              onApplyPickup: _applyAddressToPickup,
                              onApplyDropoff: _applyAddressToDropoff,
                            ),
                          if (_step == 1)
                            WizardStepDetails(
                              serviceType: _serviceType,
                              usesTalangan: _usesTalangan,
                              merchantCtrl: _merchantCtrl,
                              talanganCtrl: _talanganCtrl,
                              packageDescCtrl: _packageDescCtrl,
                              notesCtrl: _notesCtrl,
                              items: _items,
                              weightKg: _weightKg,
                              isFragile: _isFragile,
                              onAddItem: () => setState(
                                () => _items.add(
                                  WizardDraftItem(
                                    name: '',
                                    qty: 1,
                                    notes: '',
                                    price: 0,
                                  ),
                                ),
                              ),
                              onRemoveItem: (idx) => setState(() {
                                _items[idx].dispose();
                                _items.removeAt(idx);
                              }),
                              onWeightChanged: (v) =>
                                  setState(() => _weightKg = v),
                              onFragileChanged: (v) =>
                                  setState(() => _isFragile = v),
                            ),
                          if (_step == 2)
                            WizardStepSummary(
                              promoCtrl: _promoCtrl,
                              quoting: _quoting,
                              quote: _quote,
                              paymentMethod: _paymentMethod,
                              onApplyPromo: _fetchQuote,
                              onPaymentChanged: (v) =>
                                  setState(() => _paymentMethod = v),
                            ),
                        ],
                      ),
                    ),
                  ),
                  WizardBottomBar(
                    currentStep: _step,
                    submitting: _submitting,
                    onBack: () => setState(() => _step -= 1),
                    onNext: _goNextStep,
                    onSubmit: _submitOrder,
                  ),
                ],
              ),
      ),
    );
  }
}
