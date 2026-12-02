import 'package:flutter/material.dart';
import '../../../core/app_theme.dart';
import '../../widgets/antarkota_widgets.dart';

class HomeHowItWorksSection extends StatelessWidget {
  const HomeHowItWorksSection({super.key});

  @override
  Widget build(BuildContext context) {
    const steps = [
      ('01', 'Pilih Layanan', 'Makanan, Minuman, Pasar, Paket, atau Barang'),
      ('02', 'Isi Detail', 'Daftar belanja talangan atau berat paket kg'),
      ('03', 'Pantau Kurir', 'Tracking peta live & chat langsung kurir'),
      ('04', 'PIN 4-Digit', 'Serah terima aman terverifikasi PIN'),
    ];
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text(
          'Cara Kerja AntarKota',
          style: TextStyle(
            fontSize: 17,
            fontWeight: FontWeight.w800,
            color: AppColors.inkPrimary,
          ),
        ),
        const SizedBox(height: 10),
        Column(
          children: steps
              .map(
                (s) => Padding(
                  padding: const EdgeInsets.only(bottom: 10),
                  child: LayeredCard(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 14,
                      vertical: 12,
                    ),
                    radius: 16,
                    child: Row(
                      children: [
                        Container(
                          width: 34,
                          height: 34,
                          alignment: Alignment.center,
                          decoration: const BoxDecoration(
                            gradient: AppColors.orangeGradient,
                            shape: BoxShape.circle,
                          ),
                          child: Text(
                            s.$1,
                            style: const TextStyle(
                              fontSize: 12,
                              fontWeight: FontWeight.w800,
                              color: Colors.white,
                            ),
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                s.$2,
                                style: const TextStyle(
                                  fontSize: 13.5,
                                  fontWeight: FontWeight.w800,
                                  color: AppColors.inkPrimary,
                                ),
                              ),
                              Text(
                                s.$3,
                                style: const TextStyle(
                                  fontSize: 12,
                                  fontWeight: FontWeight.w500,
                                  color: AppColors.inkSecondary,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              )
              .toList(),
        ),
      ],
    );
  }
}
