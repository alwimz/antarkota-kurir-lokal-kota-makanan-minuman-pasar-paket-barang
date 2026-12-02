import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/zone_models.dart';

Future<void> showHomeAddressPicker(
  BuildContext context, {
  required List<CustomerAddressModel> addresses,
  required CustomerAddressModel? selectedAddress,
  required ValueChanged<CustomerAddressModel> onSelected,
  required VoidCallback onManageAddresses,
}) {
  return showModalBottomSheet<void>(
    context: context,
    backgroundColor: Colors.white,
    shape: const RoundedRectangleBorder(
      borderRadius: BorderRadius.vertical(top: Radius.circular(28)),
    ),
    builder: (ctx) => SafeArea(
      child: Padding(
        padding: const EdgeInsets.fromLTRB(20, 14, 20, 20),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  'Pilih Alamat Antar',
                  style: TextStyle(
                    fontSize: 17,
                    fontWeight: FontWeight.w800,
                    color: AppColors.inkPrimary,
                  ),
                ),
                TextButton(
                  onPressed: () {
                    Navigator.of(ctx).pop();
                    onManageAddresses();
                  },
                  child: const Text(
                    'Kelola Alamat',
                    style: TextStyle(fontWeight: FontWeight.w700),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 10),
            if (addresses.isEmpty)
              const Padding(
                padding: EdgeInsets.symmetric(vertical: 16),
                child: Text(
                  'Belum ada alamat tersimpan. Tambahkan di menu Kelola Alamat.',
                  style: TextStyle(color: AppColors.inkSecondary),
                ),
              )
            else
              ...addresses.map(
                (addr) => ListTile(
                  contentPadding: EdgeInsets.zero,
                  leading: CircleAvatar(
                    backgroundColor: addr.id == selectedAddress?.id
                        ? AppColors.primarySoft
                        : AppColors.surfaceMuted,
                    child: Icon(
                      LucideIcons.mapPin,
                      size: 18,
                      color: addr.id == selectedAddress?.id
                          ? AppColors.primary
                          : AppColors.inkSecondary,
                    ),
                  ),
                  title: Text(
                    '${addr.label} • ${addr.zoneName ?? ''}',
                    style: const TextStyle(
                      fontWeight: FontWeight.w700,
                      fontSize: 14,
                    ),
                  ),
                  subtitle: Text(
                    addr.fullAddress,
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(fontSize: 12.5),
                  ),
                  trailing: addr.id == selectedAddress?.id
                      ? const Icon(
                          LucideIcons.circleCheck,
                          color: AppColors.primary,
                        )
                      : null,
                  onTap: () {
                    onSelected(addr);
                    Navigator.of(ctx).pop();
                  },
                ),
              ),
          ],
        ),
      ),
    ),
  );
}
