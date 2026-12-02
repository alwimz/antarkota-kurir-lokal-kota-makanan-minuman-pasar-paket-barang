import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../../domain/models/zone_models.dart';
import '../../widgets/antarkota_widgets.dart';
import 'home_how_it_works.dart';

class HomeCurvedHeader extends StatelessWidget {
  const HomeCurvedHeader({
    super.key,
    required this.firstName,
    required this.selectedAddress,
    required this.onTapAvatar,
    required this.onTapAddress,
  });

  final String firstName;
  final CustomerAddressModel? selectedAddress;
  final VoidCallback onTapAvatar;
  final VoidCallback onTapAddress;

  @override
  Widget build(BuildContext context) {
    final addrTitle = selectedAddress != null
        ? '${selectedAddress!.label} • ${(selectedAddress!.zoneName ?? '').replaceFirst('Kecamatan ', '')}'
        : 'Pilih Alamat Favorit';
    final addrSub = selectedAddress?.fullAddress ??
        'Ketuk untuk memilih titik antar di Kota Malang';

    return Container(
      decoration: const BoxDecoration(
        gradient: AppColors.cobaltGradient,
        borderRadius: BorderRadius.vertical(bottom: Radius.circular(30)),
      ),
      padding: const EdgeInsets.fromLTRB(20, 14, 20, 22),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Halo, $firstName!',
                      style: const TextStyle(
                        fontSize: 21,
                        fontWeight: FontWeight.w800,
                        color: Colors.white,
                      ),
                    ),
                    const SizedBox(height: 3),
                    const Text(
                      'Mau kirim atau titip beli apa hari ini?',
                      style: TextStyle(
                        fontSize: 13,
                        fontWeight: FontWeight.w500,
                        color: Color(0xFFDBEAFE),
                      ),
                    ),
                  ],
                ),
              ),
              GestureDetector(
                onTap: onTapAvatar,
                child: Container(
                  width: 46,
                  height: 46,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    border: Border.all(color: Colors.white, width: 2),
                    boxShadow: AppColors.cardShadow,
                  ),
                  child: ClipOval(
                    child: Image.asset(
                      'assets/images/avatar-customer-default.png',
                      fit: BoxFit.cover,
                      cacheWidth: 160,
                      gaplessPlayback: true,
                    ),
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),
          GestureDetector(
            onTap: onTapAddress,
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(18),
                boxShadow: AppColors.floatingShadow,
              ),
              child: Row(
                children: [
                  Container(
                    width: 38,
                    height: 38,
                    decoration: const BoxDecoration(
                      color: AppColors.secondarySoft,
                      shape: BoxShape.circle,
                    ),
                    child: const Icon(
                      LucideIcons.mapPin,
                      color: AppColors.secondaryDeep,
                      size: 19,
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Antar ke • $addrTitle',
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(
                            fontSize: 11.5,
                            fontWeight: FontWeight.w700,
                            color: AppColors.primary,
                          ),
                        ),
                        const SizedBox(height: 2),
                        Text(
                          addrSub,
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(
                            fontSize: 13,
                            fontWeight: FontWeight.w700,
                            color: AppColors.inkPrimary,
                          ),
                        ),
                      ],
                    ),
                  ),
                  const Icon(
                    LucideIcons.chevronDown,
                    color: AppColors.inkSecondary,
                    size: 18,
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class HomeMerchantsAndPromo extends StatelessWidget {
  const HomeMerchantsAndPromo({
    super.key,
    required this.promo,
    required this.onSelectMerchant,
  });

  final PromoCodeModel? promo;
  final void Function(
    String serviceType, {
    String? merchantName,
    List<OrderItemModel>? prefilledItems,
    int? estimatedCost,
  }) onSelectMerchant;

  static const _merchants = [
    (
      name: 'Warung Nusantara Bu Sari',
      service: 'makanan',
      eta: '20–30 mnt',
      rating: '4.9',
      asset: 'assets/images/merchant-warung-nusantara.png',
      sampleItem: 'Ayam Goreng Lengkuas + Nasi',
      samplePrice: 22000,
    ),
    (
      name: 'Kedai Kopi Kota',
      service: 'minuman',
      eta: '15–25 mnt',
      rating: '4.8',
      asset: 'assets/images/merchant-kopi-kota.png',
      sampleItem: 'Es Kopi Susu Gula Aren',
      samplePrice: 18000,
    ),
    (
      name: 'Pasar Pagi Segar',
      service: 'pasar',
      eta: '30–40 mnt',
      rating: '4.9',
      asset: 'assets/images/merchant-pasar-pagi.png',
      sampleItem: 'Paket Sayur & Ayam Segar',
      samplePrice: 45000,
    ),
  ];

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text(
          'Rekomendasi Titip Beli Populer',
          style: TextStyle(
            fontSize: 17,
            fontWeight: FontWeight.w800,
            color: AppColors.inkPrimary,
          ),
        ),
        const SizedBox(height: 10),
        SizedBox(
          height: 204,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            itemCount: _merchants.length,
            separatorBuilder: (_, _) => const SizedBox(width: 12),
            itemBuilder: (context, index) {
              final m = _merchants[index];
              return SizedBox(
                width: 222,
                child: LayeredCard(
                  padding: EdgeInsets.zero,
                  onTap: () => onSelectMerchant(
                    m.service,
                    merchantName: m.name,
                    prefilledItems: [
                      OrderItemModel(
                        itemName: m.sampleItem,
                        qty: 1,
                        estimatedPriceIdr: m.samplePrice,
                      ),
                    ],
                    estimatedCost: m.samplePrice,
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Stack(
                        children: [
                          ClipRRect(
                            borderRadius: const BorderRadius.vertical(
                              top: Radius.circular(20),
                            ),
                            child: Image.asset(
                              m.asset,
                              height: 104,
                              width: double.infinity,
                              fit: BoxFit.cover,
                              cacheWidth: 480,
                              gaplessPlayback: true,
                            ),
                          ),
                          Positioned(
                            top: 8,
                            right: 8,
                            child: Container(
                              padding: const EdgeInsets.symmetric(
                                horizontal: 8,
                                vertical: 4,
                              ),
                              decoration: BoxDecoration(
                                color: Colors.white.withValues(alpha: 0.94),
                                borderRadius: BorderRadius.circular(999),
                              ),
                              child: Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  const Icon(
                                    Icons.star_rounded,
                                    size: 14,
                                    color: AppColors.secondary,
                                  ),
                                  const SizedBox(width: 3),
                                  Text(
                                    m.rating,
                                    style: const TextStyle(
                                      fontSize: 11.5,
                                      fontWeight: FontWeight.w800,
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        ],
                      ),
                      Padding(
                        padding: const EdgeInsets.fromLTRB(12, 10, 12, 10),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              m.name,
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                              style: const TextStyle(
                                fontSize: 13.5,
                                fontWeight: FontWeight.w800,
                                color: AppColors.inkPrimary,
                              ),
                            ),
                            const SizedBox(height: 3),
                            Text(
                              'Estimasi ${m.eta}',
                              style: const TextStyle(
                                fontSize: 11.5,
                                fontWeight: FontWeight.w600,
                                color: AppColors.inkMuted,
                              ),
                            ),
                            const SizedBox(height: 8),
                            Container(
                              padding: const EdgeInsets.symmetric(
                                horizontal: 10,
                                vertical: 5,
                              ),
                              decoration: BoxDecoration(
                                color: AppColors.primarySoft,
                                borderRadius: BorderRadius.circular(999),
                              ),
                              child: const Text(
                                'Titip Beli Sekarang →',
                                style: TextStyle(
                                  fontSize: 11.5,
                                  fontWeight: FontWeight.w800,
                                  color: AppColors.primary,
                                ),
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              );
            },
          ),
        ),
        if (promo != null) ...[
          const SizedBox(height: 20),
          _buildPromoBanner(context, promo!),
        ],
        const SizedBox(height: 20),
        const HomeHowItWorksSection(),
      ],
    );
  }

  Widget _buildPromoBanner(BuildContext context, PromoCodeModel p) {
    return Container(
      decoration: BoxDecoration(
        gradient: AppColors.promoGradient,
        borderRadius: BorderRadius.circular(22),
        boxShadow: AppColors.floatingShadow,
      ),
      padding: const EdgeInsets.all(16),
      child: Row(
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 8,
                    vertical: 4,
                  ),
                  decoration: BoxDecoration(
                    color: Colors.white.withValues(alpha: 0.2),
                    borderRadius: BorderRadius.circular(999),
                  ),
                  child: const Text(
                    'PROMO AKTIF KOTA',
                    style: TextStyle(
                      fontSize: 10.5,
                      fontWeight: FontWeight.w800,
                      color: Colors.white,
                    ),
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  p.title,
                  style: const TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.w800,
                    color: Colors.white,
                    height: 1.25,
                  ),
                ),
                const SizedBox(height: 10),
                GestureDetector(
                  onTap: () {
                    Clipboard.setData(ClipboardData(text: p.code));
                    showAppSnackBar(context, 'Kode promo ${p.code} disalin!');
                  },
                  child: Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 12,
                      vertical: 7,
                    ),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(999),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text(
                          p.code,
                          style: const TextStyle(
                            fontSize: 12.5,
                            fontWeight: FontWeight.w800,
                            color: AppColors.primaryDeep,
                          ),
                        ),
                        const SizedBox(width: 6),
                        const Icon(
                          LucideIcons.copy,
                          size: 13,
                          color: AppColors.secondaryDeep,
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(width: 10),
          Image.asset(
            'assets/images/promo-banner-gift.png',
            width: 86,
            height: 86,
            fit: BoxFit.contain,
            cacheWidth: 240,
            gaplessPlayback: true,
          ),
        ],
      ),
    );
  }
}
