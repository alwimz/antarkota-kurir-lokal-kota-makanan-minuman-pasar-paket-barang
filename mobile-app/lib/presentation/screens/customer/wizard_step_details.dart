import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../widgets/antarkota_widgets.dart';

class WizardDraftItem {
  WizardDraftItem({
    required String name,
    required int qty,
    required String notes,
    required int price,
  })  : nameCtrl = TextEditingController(text: name),
        qtyCtrl = TextEditingController(text: qty.toString()),
        notesCtrl = TextEditingController(text: notes),
        priceCtrl = TextEditingController(text: price > 0 ? price.toString() : '');

  final TextEditingController nameCtrl;
  final TextEditingController qtyCtrl;
  final TextEditingController notesCtrl;
  final TextEditingController priceCtrl;

  void dispose() {
    nameCtrl.dispose();
    qtyCtrl.dispose();
    notesCtrl.dispose();
    priceCtrl.dispose();
  }
}

class WizardStepDetails extends StatelessWidget {
  const WizardStepDetails({
    super.key,
    required this.serviceType,
    required this.usesTalangan,
    required this.merchantCtrl,
    required this.talanganCtrl,
    required this.packageDescCtrl,
    required this.notesCtrl,
    required this.items,
    required this.weightKg,
    required this.isFragile,
    required this.onAddItem,
    required this.onRemoveItem,
    required this.onWeightChanged,
    required this.onFragileChanged,
  });

  final String serviceType;
  final bool usesTalangan;
  final TextEditingController merchantCtrl;
  final TextEditingController talanganCtrl;
  final TextEditingController packageDescCtrl;
  final TextEditingController notesCtrl;
  final List<WizardDraftItem> items;
  final double weightKg;
  final bool isFragile;
  final VoidCallback onAddItem;
  final ValueChanged<int> onRemoveItem;
  final ValueChanged<double> onWeightChanged;
  final ValueChanged<bool> onFragileChanged;

  @override
  Widget build(BuildContext context) {
    if (usesTalangan) {
      return LayeredCard(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text(
              'Daftar Belanja & Estimasi Talangan',
              style: TextStyle(
                fontSize: 15.5,
                fontWeight: FontWeight.w800,
                color: AppColors.inkPrimary,
              ),
            ),
            const SizedBox(height: 12),
            TextField(
              controller: merchantCtrl,
              decoration: const InputDecoration(
                hintText: 'Nama Warung / Kedai / Lapak Pasar (opsional)',
                prefixIcon: Icon(LucideIcons.store, size: 18),
              ),
            ),
            const SizedBox(height: 14),
            ...List.generate(items.length, (idx) {
              final item = items[idx];
              return Container(
                margin: const EdgeInsets.only(bottom: 12),
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: AppColors.surfaceMuted,
                  borderRadius: BorderRadius.circular(16),
                ),
                child: Column(
                  children: [
                    Row(
                      children: [
                        Expanded(
                          child: Text(
                            'Item #${idx + 1}',
                            style: const TextStyle(
                              fontWeight: FontWeight.w700,
                              fontSize: 12.5,
                              color: AppColors.primary,
                            ),
                          ),
                        ),
                        if (items.length > 1)
                          IconButton(
                            onPressed: () => onRemoveItem(idx),
                            icon: const Icon(
                              LucideIcons.trash2,
                              size: 16,
                              color: AppColors.danger,
                            ),
                            visualDensity: VisualDensity.compact,
                          ),
                      ],
                    ),
                    TextField(
                      controller: item.nameCtrl,
                      decoration: const InputDecoration(
                        hintText: 'Nama menu / barang belanjaan',
                        fillColor: Colors.white,
                      ),
                    ),
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        SizedBox(
                          width: 82,
                          child: TextField(
                            controller: item.qtyCtrl,
                            keyboardType: TextInputType.number,
                            decoration: const InputDecoration(
                              hintText: 'Qty',
                              fillColor: Colors.white,
                            ),
                          ),
                        ),
                        const SizedBox(width: 8),
                        Expanded(
                          child: TextField(
                            controller: item.notesCtrl,
                            decoration: InputDecoration(
                              hintText: serviceType == 'minuman'
                                  ? 'Less ice / anti tumpah'
                                  : 'Catatan pedas / ukuran',
                              fillColor: Colors.white,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              );
            }),
            SizedBox(
              width: double.infinity,
              height: 46,
              child: OutlinedButton.icon(
                onPressed: onAddItem,
                icon: const Icon(LucideIcons.plus, size: 17),
                label: const Text('Tambah Item Belanja'),
              ),
            ),
            const SizedBox(height: 14),
            const Text(
              'Perkiraan Total Modal Talangan Kurir (Rp)',
              style: TextStyle(
                fontSize: 12.5,
                fontWeight: FontWeight.w700,
                color: AppColors.inkPrimary,
              ),
            ),
            const SizedBox(height: 6),
            TextField(
              controller: talanganCtrl,
              keyboardType: TextInputType.number,
              decoration: const InputDecoration(
                hintText: 'Contoh: 45000 (isi 0 jika sudah bayar ke toko)',
                prefixIcon: Icon(LucideIcons.wallet, size: 18),
              ),
            ),
            const SizedBox(height: 10),
            TextField(
              controller: notesCtrl,
              decoration: const InputDecoration(
                hintText: 'Catatan tambahan untuk kurir (opsional)',
              ),
            ),
          ],
        ),
      );
    }

    return LayeredCard(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Detail Paket / Barang & Berat',
            style: TextStyle(
              fontSize: 15.5,
              fontWeight: FontWeight.w800,
              color: AppColors.inkPrimary,
            ),
          ),
          const SizedBox(height: 12),
          TextField(
            controller: packageDescCtrl,
            maxLines: 3,
            decoration: const InputDecoration(
              hintText: 'Contoh: 2 dus paket baju olshop tersegel rapi',
            ),
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text(
                'Estimasi Berat (kg)',
                style: TextStyle(
                  fontSize: 13.5,
                  fontWeight: FontWeight.w700,
                  color: AppColors.inkPrimary,
                ),
              ),
              Row(
                children: [
                  IconButton.filledTonal(
                    onPressed:
                        weightKg > 0.5 ? () => onWeightChanged(weightKg - 0.5) : null,
                    icon: const Icon(LucideIcons.minus, size: 16),
                  ),
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 14),
                    child: Text(
                      '${weightKg.toStringAsFixed(1)} kg',
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w800,
                      ).merge(AppFormat.tabular),
                    ),
                  ),
                  IconButton.filledTonal(
                    onPressed:
                        weightKg < 100 ? () => onWeightChanged(weightKg + 0.5) : null,
                    icon: const Icon(LucideIcons.plus, size: 16),
                  ),
                ],
              ),
            ],
          ),
          const SizedBox(height: 8),
          SwitchListTile(
            contentPadding: EdgeInsets.zero,
            title: const Text(
              'Barang Mudah Pecah (Fragile)',
              style: TextStyle(fontSize: 13.5, fontWeight: FontWeight.w700),
            ),
            subtitle: const Text(
              'Kurir mendapat penanda khusus penanganan hati-hati',
              style: TextStyle(fontSize: 12),
            ),
            value: isFragile,
            onChanged: onFragileChanged,
          ),
          const SizedBox(height: 8),
          TextField(
            controller: notesCtrl,
            decoration: const InputDecoration(
              hintText: 'Catatan penjemputan / patokan (opsional)',
            ),
          ),
        ],
      ),
    );
  }
}
