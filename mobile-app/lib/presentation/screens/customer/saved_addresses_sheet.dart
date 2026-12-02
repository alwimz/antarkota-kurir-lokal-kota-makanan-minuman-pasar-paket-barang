import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/zone_models.dart';
import '../../widgets/antarkota_widgets.dart';

class SavedAddressesScreen extends StatefulWidget {
  const SavedAddressesScreen({super.key, required this.deps});

  final AppDependencies deps;

  @override
  State<SavedAddressesScreen> createState() => _SavedAddressesScreenState();
}

class _SavedAddressesScreenState extends State<SavedAddressesScreen> {
  bool _loading = true;
  String? _error;
  List<CustomerAddressModel> _addresses = [];
  List<ZoneModel> _zones = [];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final results = await Future.wait([
        widget.deps.customer.fetchAddresses(),
        widget.deps.publicRepo.fetchZones(),
      ]);
      if (!mounted) return;
      setState(() {
        _addresses = results[0] as List<CustomerAddressModel>;
        _zones = results[1] as List<ZoneModel>;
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
        _error = 'Gagal memuat alamat favorit: $e';
        _loading = false;
      });
    }
  }

  Future<void> _deleteAddress(CustomerAddressModel addr) async {
    try {
      await widget.deps.customer.deleteAddress(addr.id);
      if (!mounted) return;
      showAppSnackBar(context, 'Alamat ${addr.label} dihapus.');
      _load();
    } on ApiException catch (e) {
      if (!mounted) return;
      showAppSnackBar(context, e.message, isError: true);
    } catch (e) {
      if (!mounted) return;
      showAppSnackBar(context, 'Gagal menghapus alamat: $e', isError: true);
    }
  }

  void _openForm({CustomerAddressModel? existing}) {
    final labelCtrl = TextEditingController(text: existing?.label ?? 'Rumah');
    final nameCtrl = TextEditingController(text: existing?.recipientName ?? '');
    final phoneCtrl =
        TextEditingController(text: existing?.recipientPhone ?? '');
    final addrCtrl = TextEditingController(text: existing?.fullAddress ?? '');
    final notesCtrl = TextEditingController(text: existing?.notes ?? '');
    int? zoneId =
        existing?.zoneId ?? (_zones.isNotEmpty ? _zones.first.id : null);
    bool isDefault = existing?.isDefault ?? false;
    bool saving = false;
    String? formErr;

    showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(28)),
      ),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheetState) => Padding(
          padding: EdgeInsets.fromLTRB(
            20,
            16,
            20,
            MediaQuery.of(ctx).viewInsets.bottom + 20,
          ),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Text(
                  existing == null
                      ? 'Tambah Alamat Favorit'
                      : 'Ubah Alamat Favorit',
                  style: const TextStyle(
                    fontSize: 17,
                    fontWeight: FontWeight.w800,
                  ),
                ),
                if (formErr != null) ...[
                  const SizedBox(height: 10),
                  ErrorBanner(message: formErr!),
                ],
                const SizedBox(height: 12),
                TextField(
                  controller: labelCtrl,
                  decoration: const InputDecoration(
                    hintText: 'Label (Rumah, Kantor, Toko)',
                  ),
                ),
                const SizedBox(height: 10),
                DropdownButtonFormField<int>(
                  initialValue: zoneId,
                  isExpanded: true,
                  items: _zones
                      .map(
                        (z) => DropdownMenuItem(
                          value: z.id,
                          child: Text(z.name, overflow: TextOverflow.ellipsis),
                        ),
                      )
                      .toList(),
                  onChanged: (v) => setSheetState(() => zoneId = v),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: nameCtrl,
                  decoration: const InputDecoration(hintText: 'Nama Penerima'),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: phoneCtrl,
                  keyboardType: TextInputType.phone,
                  decoration: const InputDecoration(hintText: 'No. HP Penerima'),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: addrCtrl,
                  maxLines: 2,
                  decoration:
                      const InputDecoration(hintText: 'Alamat Lengkap'),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: notesCtrl,
                  decoration: const InputDecoration(
                    hintText: 'Patokan / catatan (opsional)',
                  ),
                ),
                SwitchListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text('Jadikan Alamat Utama'),
                  value: isDefault,
                  onChanged: (v) => setSheetState(() => isDefault = v),
                ),
                const SizedBox(height: 10),
                SizedBox(
                  height: 50,
                  child: ElevatedButton(
                    onPressed: saving
                        ? null
                        : () async {
                            if (zoneId == null) return;
                            setSheetState(() {
                              saving = true;
                              formErr = null;
                            });
                            try {
                              if (existing == null) {
                                await widget.deps.customer.createAddress(
                                  zoneId: zoneId!,
                                  label: labelCtrl.text,
                                  recipientName: nameCtrl.text,
                                  recipientPhone: phoneCtrl.text,
                                  fullAddress: addrCtrl.text,
                                  notes: notesCtrl.text,
                                  isDefault: isDefault,
                                );
                              } else {
                                await widget.deps.customer.updateAddress(
                                  existing.id,
                                  zoneId: zoneId!,
                                  label: labelCtrl.text,
                                  recipientName: nameCtrl.text,
                                  recipientPhone: phoneCtrl.text,
                                  fullAddress: addrCtrl.text,
                                  notes: notesCtrl.text,
                                  isDefault: isDefault,
                                );
                              }
                              if (!ctx.mounted) return;
                              Navigator.of(ctx).pop();
                              _load();
                            } on ApiException catch (e) {
                              setSheetState(() {
                                saving = false;
                                formErr = e.message;
                              });
                            } catch (e) {
                              setSheetState(() {
                                saving = false;
                                formErr = 'Gagal menyimpan alamat: $e';
                              });
                            }
                          },
                    child: saving
                        ? const SizedBox(
                            width: 20,
                            height: 20,
                            child: CircularProgressIndicator(
                              strokeWidth: 2,
                              color: Colors.white,
                            ),
                          )
                        : const Text('Simpan Alamat'),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.canvas,
      appBar: AppBar(
        backgroundColor: Colors.white,
        title: const Text('Alamat Favorit'),
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _openForm(),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
        icon: const Icon(LucideIcons.plus),
        label: const Text('Tambah Alamat'),
      ),
      body: SafeArea(
        child: _loading
            ? const Padding(
                padding: EdgeInsets.all(16),
                child: ShimmerLoadingList(itemCount: 3),
              )
            : RefreshIndicator(
                onRefresh: _load,
                child: ListView(
                  padding: const EdgeInsets.fromLTRB(16, 16, 16, 90),
                  children: [
                    if (_error != null) ...[
                      ErrorBanner(message: _error!, onRetry: _load),
                      const SizedBox(height: 14),
                    ],
                    if (_addresses.isEmpty)
                      EmptyStateCard(
                        title: 'Belum Ada Alamat Tersimpan',
                        subtitle:
                            'Simpan alamat Rumah, Kantor, atau Toko agar checkout cukup sekali ketuk.',
                        ctaLabel: 'Tambah Alamat Sekarang',
                        onCtaPressed: () => _openForm(),
                      )
                    else
                      ..._addresses.map(
                        (a) => Padding(
                          padding: const EdgeInsets.only(bottom: 12),
                          child: LayeredCard(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Row(
                                  children: [
                                    Container(
                                      padding: const EdgeInsets.symmetric(
                                        horizontal: 10,
                                        vertical: 4,
                                      ),
                                      decoration: BoxDecoration(
                                        color: a.isDefault
                                            ? AppColors.primarySoft
                                            : AppColors.surfaceMuted,
                                        borderRadius: BorderRadius.circular(999),
                                      ),
                                      child: Text(
                                        a.isDefault
                                            ? '${a.label} (Utama)'
                                            : a.label,
                                        style: TextStyle(
                                          fontSize: 12,
                                          fontWeight: FontWeight.w800,
                                          color: a.isDefault
                                              ? AppColors.primary
                                              : AppColors.inkPrimary,
                                        ),
                                      ),
                                    ),
                                    const Spacer(),
                                    IconButton(
                                      onPressed: () => _openForm(existing: a),
                                      icon: const Icon(
                                        LucideIcons.pencil,
                                        size: 17,
                                        color: AppColors.primary,
                                      ),
                                    ),
                                    IconButton(
                                      onPressed: () => _deleteAddress(a),
                                      icon: const Icon(
                                        LucideIcons.trash2,
                                        size: 17,
                                        color: AppColors.danger,
                                      ),
                                    ),
                                  ],
                                ),
                                Text(
                                  '${a.recipientName} • ${a.recipientPhone}',
                                  style: const TextStyle(
                                    fontSize: 13.5,
                                    fontWeight: FontWeight.w800,
                                  ),
                                ),
                                const SizedBox(height: 4),
                                Text(
                                  a.fullAddress,
                                  style: const TextStyle(
                                    fontSize: 13,
                                    color: AppColors.inkSecondary,
                                  ),
                                ),
                                if (a.zoneName != null) ...[
                                  const SizedBox(height: 4),
                                  Text(
                                    a.zoneName!,
                                    style: const TextStyle(
                                      fontSize: 12,
                                      fontWeight: FontWeight.w700,
                                      color: AppColors.primary,
                                    ),
                                  ),
                                ],
                              ],
                            ),
                          ),
                        ),
                      ),
                  ],
                ),
              ),
      ),
    );
  }
}
