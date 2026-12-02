import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../widgets/antarkota_widgets.dart';

class WizardStepSummary extends StatelessWidget {
  const WizardStepSummary({
    super.key,
    required this.promoCtrl,
    required this.quoting,
    required this.quote,
    required this.paymentMethod,
    required this.onApplyPromo,
    required this.onPaymentChanged,
  });

  final TextEditingController promoCtrl;
  final bool quoting;
  final OrderQuoteModel? quote;
  final String paymentMethod;
  final VoidCallback onApplyPromo;
  final ValueChanged<String> onPaymentChanged;

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        LayeredCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Kode Promo Ongkir',
                style: TextStyle(
                  fontSize: 14.5,
                  fontWeight: FontWeight.w800,
                  color: AppColors.inkPrimary,
                ),
              ),
              const SizedBox(height: 10),
              Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: promoCtrl,
                      textCapitalization: TextCapitalization.characters,
                      decoration: const InputDecoration(
                        hintText: 'Mis. HEMATKOTA30',
                      ),
                    ),
                  ),
                  const SizedBox(width: 10),
                  SizedBox(
                    height: 48,
                    child: ElevatedButton(
                      onPressed: quoting ? null : onApplyPromo,
                      style: ElevatedButton.styleFrom(
                        minimumSize: const Size(88, 48),
                        backgroundColor: AppColors.secondary,
                      ),
                      child: const Text('PAKAI'),
                    ),
                  ),
                ],
              ),
              if (quote?.promoMessage != null) ...[
                const SizedBox(height: 8),
                Text(
                  quote!.promoMessage!,
                  style: TextStyle(
                    fontSize: 12.5,
                    fontWeight: FontWeight.w700,
                    color: quote!.promoValid ? AppColors.mint : AppColors.danger,
                  ),
                ),
              ],
            ],
          ),
        ),
        const SizedBox(height: 14),
        if (quoting)
          const ShimmerLoadingList(itemCount: 1)
        else if (quote != null)
          Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              gradient: AppColors.cobaltGradient,
              borderRadius: BorderRadius.circular(22),
              boxShadow: AppColors.floatingShadow,
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text(
                      'Rincian Estimasi Ongkir',
                      style: TextStyle(
                        fontSize: 14.5,
                        fontWeight: FontWeight.w800,
                        color: Colors.white,
                      ),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 10,
                        vertical: 4,
                      ),
                      decoration: BoxDecoration(
                        color: Colors.white.withValues(alpha: 0.16),
                        borderRadius: BorderRadius.circular(999),
                      ),
                      child: Text(
                        '${quote!.distanceKm.toStringAsFixed(1)} km • ${quote!.etaMinutes} mnt',
                        style: const TextStyle(
                          fontSize: 11.5,
                          fontWeight: FontWeight.w700,
                          color: Colors.white,
                        ).merge(AppFormat.tabular),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 14),
                _quoteRow('Tarif Dasar Zona', AppFormat.rupiah(quote!.baseFareIdr)),
                _quoteRow('Tarif Jarak Haversine', AppFormat.rupiah(quote!.distanceFareIdr)),
                if (quote!.weightSurchargeIdr > 0)
                  _quoteRow('Tambahan Berat (>5kg)', AppFormat.rupiah(quote!.weightSurchargeIdr)),
                if (quote!.jastipFeeIdr > 0)
                  _quoteRow('Biaya Jasa Titip', AppFormat.rupiah(quote!.jastipFeeIdr)),
                if (quote!.discountIdr > 0)
                  _quoteRow('Diskon Promo', '- ${AppFormat.rupiah(quote!.discountIdr)}'),
                if (quote!.estimatedItemCostIdr > 0)
                  _quoteRow('Estimasi Talangan Barang', AppFormat.rupiah(quote!.estimatedItemCostIdr)),
                const Divider(color: Colors.white24, height: 22),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text(
                      'Grand Total',
                      style: TextStyle(
                        fontSize: 15,
                        fontWeight: FontWeight.w700,
                        color: Color(0xFFDBEAFE),
                      ),
                    ),
                    Text(
                      AppFormat.rupiah(quote!.grandTotalIdr),
                      style: const TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.w800,
                        color: Colors.white,
                      ).merge(AppFormat.tabular),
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
              const Text(
                'Metode Pembayaran',
                style: TextStyle(
                  fontSize: 14.5,
                  fontWeight: FontWeight.w800,
                  color: AppColors.inkPrimary,
                ),
              ),
              const SizedBox(height: 8),
              _payOption(
                'tunai_penjemput',
                'Tunai di Penjemput',
                'Bayar ongkir langsung ke kurir saat penjemputan',
              ),
              _payOption(
                'cod_penerima',
                'COD di Penerima (Talangan Kurir)',
                'Penerima bayar ongkir + talangan barang saat tiba',
              ),
              _payOption(
                'saldo_transfer',
                'Transfer / Non-Tunai',
                'Pembayaran terverifikasi non-tunai antar-kota',
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _payOption(String code, String title, String sub) {
    final selected = paymentMethod == code;
    return GestureDetector(
      onTap: () => onPaymentChanged(code),
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 180),
        margin: const EdgeInsets.only(top: 8),
        padding: const EdgeInsets.all(12),
        decoration: BoxDecoration(
          color: selected ? AppColors.primarySoft : AppColors.surfaceMuted,
          borderRadius: BorderRadius.circular(14),
        ),
        child: Row(
          children: [
            Icon(
              selected ? LucideIcons.circleCheck : LucideIcons.circle,
              color: selected ? AppColors.primary : AppColors.inkMuted,
              size: 19,
            ),
            const SizedBox(width: 10),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: const TextStyle(
                      fontSize: 13.5,
                      fontWeight: FontWeight.w700,
                      color: AppColors.inkPrimary,
                    ),
                  ),
                  Text(
                    sub,
                    style: const TextStyle(
                      fontSize: 11.5,
                      color: AppColors.inkSecondary,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _quoteRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 6),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(
            label,
            style: const TextStyle(
              fontSize: 12.5,
              fontWeight: FontWeight.w500,
              color: Color(0xFFDBEAFE),
            ),
          ),
          Text(
            value,
            style: const TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w700,
              color: Colors.white,
            ).merge(AppFormat.tabular),
          ),
        ],
      ),
    );
  }
}
