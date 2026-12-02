import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/zone_models.dart';
import '../../widgets/antarkota_widgets.dart';

class WizardStepAddresses extends StatelessWidget {
  const WizardStepAddresses({
    super.key,
    required this.serviceType,
    required this.onServiceChanged,
    required this.zones,
    required this.addresses,
    required this.originZoneId,
    required this.destZoneId,
    required this.onOriginZoneChanged,
    required this.onDestZoneChanged,
    required this.pickupAddrCtrl,
    required this.pickupNameCtrl,
    required this.pickupPhoneCtrl,
    required this.dropoffAddrCtrl,
    required this.recipientNameCtrl,
    required this.recipientPhoneCtrl,
    required this.onApplyPickup,
    required this.onApplyDropoff,
  });

  final String serviceType;
  final ValueChanged<String> onServiceChanged;
  final List<ZoneModel> zones;
  final List<CustomerAddressModel> addresses;
  final int? originZoneId;
  final int? destZoneId;
  final ValueChanged<int?> onOriginZoneChanged;
  final ValueChanged<int?> onDestZoneChanged;
  final TextEditingController pickupAddrCtrl;
  final TextEditingController pickupNameCtrl;
  final TextEditingController pickupPhoneCtrl;
  final TextEditingController dropoffAddrCtrl;
  final TextEditingController recipientNameCtrl;
  final TextEditingController recipientPhoneCtrl;
  final ValueChanged<CustomerAddressModel> onApplyPickup;
  final ValueChanged<CustomerAddressModel> onApplyDropoff;

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        SizedBox(
          height: 44,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            itemCount: AppServiceMeta.all.length,
            separatorBuilder: (_, _) => const SizedBox(width: 8),
            itemBuilder: (_, idx) {
              final s = AppServiceMeta.all[idx];
              final selected = s.code == serviceType;
              return ChoiceChip(
                label: Text(s.label),
                selected: selected,
                selectedColor: AppColors.primary,
                labelStyle: TextStyle(
                  color: selected ? Colors.white : AppColors.inkPrimary,
                  fontWeight: FontWeight.w700,
                  fontSize: 12.5,
                ),
                onSelected: (_) => onServiceChanged(s.code),
              );
            },
          ),
        ),
        const SizedBox(height: 14),
        LayeredCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Row(
                children: [
                  Icon(LucideIcons.store, size: 18, color: AppColors.primary),
                  SizedBox(width: 8),
                  Text(
                    'Titik Penjemputan / Toko',
                    style: TextStyle(
                      fontSize: 15,
                      fontWeight: FontWeight.w800,
                      color: AppColors.inkPrimary,
                    ),
                  ),
                ],
              ),
              if (addresses.isNotEmpty) ...[
                const SizedBox(height: 8),
                Wrap(
                  spacing: 6,
                  runSpacing: 6,
                  children: addresses
                      .map(
                        (a) => ActionChip(
                          label: Text('Pakai ${a.label}'),
                          onPressed: () => onApplyPickup(a),
                        ),
                      )
                      .toList(),
                ),
              ],
              const SizedBox(height: 12),
              _zoneDropdown('Zona Kecamatan Asal', originZoneId, onOriginZoneChanged),
              const SizedBox(height: 10),
              TextField(
                controller: pickupAddrCtrl,
                maxLines: 2,
                decoration: const InputDecoration(
                  hintText: 'Alamat lengkap jemput / nama warung...',
                ),
              ),
              const SizedBox(height: 10),
              Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: pickupNameCtrl,
                      decoration: const InputDecoration(hintText: 'Nama Kontak'),
                    ),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: TextField(
                      controller: pickupPhoneCtrl,
                      keyboardType: TextInputType.phone,
                      decoration: const InputDecoration(hintText: 'No. HP'),
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
        const SizedBox(height: 14),
        LayeredCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Row(
                children: [
                  Icon(
                    LucideIcons.mapPin,
                    size: 18,
                    color: AppColors.secondaryDeep,
                  ),
                  SizedBox(width: 8),
                  Text(
                    'Titik Tujuan / Penerima',
                    style: TextStyle(
                      fontSize: 15,
                      fontWeight: FontWeight.w800,
                      color: AppColors.inkPrimary,
                    ),
                  ),
                ],
              ),
              if (addresses.isNotEmpty) ...[
                const SizedBox(height: 8),
                Wrap(
                  spacing: 6,
                  runSpacing: 6,
                  children: addresses
                      .map(
                        (a) => ActionChip(
                          label: Text('Kirim ke ${a.label}'),
                          onPressed: () => onApplyDropoff(a),
                        ),
                      )
                      .toList(),
                ),
              ],
              const SizedBox(height: 12),
              _zoneDropdown('Zona Kecamatan Tujuan', destZoneId, onDestZoneChanged),
              const SizedBox(height: 10),
              TextField(
                controller: dropoffAddrCtrl,
                maxLines: 2,
                decoration: const InputDecoration(
                  hintText: 'Alamat lengkap pengantaran...',
                ),
              ),
              const SizedBox(height: 10),
              Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: recipientNameCtrl,
                      decoration: const InputDecoration(hintText: 'Nama Penerima'),
                    ),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: TextField(
                      controller: recipientPhoneCtrl,
                      keyboardType: TextInputType.phone,
                      decoration:
                          const InputDecoration(hintText: 'No. HP Penerima'),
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

  Widget _zoneDropdown(
    String label,
    int? value,
    ValueChanged<int?> onChanged,
  ) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontSize: 12,
            fontWeight: FontWeight.w700,
            color: AppColors.inkSecondary,
          ),
        ),
        const SizedBox(height: 5),
        DropdownButtonFormField<int>(
          initialValue: value,
          isExpanded: true,
          items: zones
              .map(
                (z) => DropdownMenuItem<int>(
                  value: z.id,
                  child: Text(
                    z.name,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      fontSize: 13.5,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                ),
              )
              .toList(),
          onChanged: onChanged,
        ),
      ],
    );
  }
}
