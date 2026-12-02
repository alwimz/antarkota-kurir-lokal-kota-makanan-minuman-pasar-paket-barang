import 'package:flutter/material.dart';
import '../../../core/app_theme.dart';

String? validateWizardAddressesStep({
  required int? originZoneId,
  required int? destZoneId,
  required String pickupAddr,
  required String dropoffAddr,
  required String pickupName,
  required String pickupPhone,
  required String recipientName,
  required String recipientPhone,
}) {
  if (originZoneId == null || destZoneId == null) {
    return 'Pilih Zona Asal dan Tujuan terlebih dahulu.';
  }
  if (pickupAddr.trim().length < 5 || dropoffAddr.trim().length < 5) {
    return 'Alamat jemput dan tujuan minimal 5 karakter.';
  }
  if (pickupName.trim().length < 2 ||
      pickupPhone.trim().length < 8 ||
      recipientName.trim().length < 2 ||
      recipientPhone.trim().length < 8) {
    return 'Nama dan nomor HP pengirim/penerima wajib lengkap.';
  }
  return null;
}

class WizardStepHeader extends StatelessWidget {
  const WizardStepHeader({super.key, required this.currentStep});

  final int currentStep;

  @override
  Widget build(BuildContext context) {
    const labels = ['1. Alamat & Zona', '2. Detail Muatan', '3. Bayar'];
    return Container(
      color: Colors.white,
      padding: const EdgeInsets.fromLTRB(16, 8, 16, 14),
      child: Row(
        children: List.generate(3, (i) {
          final active = i == currentStep;
          final done = i < currentStep;
          return Expanded(
            child: Container(
              margin: EdgeInsets.only(right: i < 2 ? 8 : 0),
              padding: const EdgeInsets.symmetric(vertical: 8, horizontal: 6),
              decoration: BoxDecoration(
                color: active
                    ? AppColors.primary
                    : done
                        ? AppColors.mintSoft
                        : AppColors.surfaceMuted,
                borderRadius: BorderRadius.circular(12),
              ),
              child: Text(
                labels[i],
                textAlign: TextAlign.center,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: TextStyle(
                  fontSize: 11.5,
                  fontWeight: FontWeight.w800,
                  color: active
                      ? Colors.white
                      : done
                          ? AppColors.mint
                          : AppColors.inkMuted,
                ),
              ),
            ),
          );
        }),
      ),
    );
  }
}

class WizardBottomBar extends StatelessWidget {
  const WizardBottomBar({
    super.key,
    required this.currentStep,
    required this.submitting,
    required this.onBack,
    required this.onNext,
    required this.onSubmit,
  });

  final int currentStep;
  final bool submitting;
  final VoidCallback onBack;
  final VoidCallback onNext;
  final VoidCallback onSubmit;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.fromLTRB(16, 10, 16, 14),
      decoration: const BoxDecoration(
        color: Colors.white,
        boxShadow: AppColors.cardShadow,
      ),
      child: Row(
        children: [
          if (currentStep > 0) ...[
            Expanded(
              flex: 2,
              child: ConstrainedBox(
                constraints: const BoxConstraints(minWidth: 118, minHeight: 52),
                child: SizedBox(
                  height: 52,
                  child: OutlinedButton(
                    onPressed: submitting ? null : onBack,
                    style: OutlinedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(horizontal: 14),
                    ),
                    child: const FittedBox(
                      fit: BoxFit.scaleDown,
                      child: Text(
                        'Kembali',
                        maxLines: 1,
                        softWrap: false,
                      ),
                    ),
                  ),
                ),
              ),
            ),
            const SizedBox(width: 10),
          ],
          Expanded(
            flex: currentStep > 0 ? 3 : 1,
            child: SizedBox(
              height: 52,
              child: ElevatedButton(
                onPressed:
                    submitting ? null : (currentStep < 2 ? onNext : onSubmit),
                style: ElevatedButton.styleFrom(
                  backgroundColor:
                      currentStep == 2 ? AppColors.secondary : AppColors.primary,
                  padding: const EdgeInsets.symmetric(horizontal: 16),
                ),
                child: submitting
                    ? const SizedBox(
                        width: 22,
                        height: 22,
                        child: CircularProgressIndicator(
                          strokeWidth: 2.5,
                          color: Colors.white,
                        ),
                      )
                    : FittedBox(
                        fit: BoxFit.scaleDown,
                        child: Text(
                          currentStep < 2 ? 'Lanjutkan' : 'Pesan Kurir Sekarang',
                          maxLines: 1,
                          softWrap: false,
                        ),
                      ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}
