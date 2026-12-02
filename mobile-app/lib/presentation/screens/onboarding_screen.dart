import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../core/app_theme.dart';
import '../../core/secure_token_storage.dart';
import '../widgets/antarkota_widgets.dart';

class OnboardingScreen extends StatefulWidget {
  const OnboardingScreen({
    super.key,
    required this.onGetStarted,
  });

  final VoidCallback onGetStarted;

  @override
  State<OnboardingScreen> createState() => _OnboardingScreenState();
}

class _OnboardingScreenState extends State<OnboardingScreen> {
  PageController _pageCtrl = PageController();
  Orientation? _lastOrientation;
  int _pageIndex = 0;

  static const _slides = [
    (
      title: 'Kirim & Titip Beli Dalam Kota Lebih Cepat',
      subtitle:
          'Dari makanan hangat, minuman kekinian, belanja pasar pagi, hingga paket & barang usaha dalam satu aplikasi.',
    ),
    (
      title: 'Titip Belanja Pakai Talangan Mitra Kurir',
      subtitle:
          'Tulis daftar item belanjaan, catatan pedas atau less ice, dan pantau perkiraan harga secara transparan.',
    ),
    (
      title: 'Lacak Live & Aman Pakai PIN 4-Digit',
      subtitle:
          'Pantau posisi kurir secara real-time, chat langsung di aplikasi, dan verifikasi serah terima dengan PIN 4-digit.',
    ),
  ];

  @override
  void dispose() {
    _pageCtrl.dispose();
    super.dispose();
  }

  Future<void> _complete() async {
    await SecureTokenStorage.markOnboardingSeen();
    widget.onGetStarted();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: OrientationBuilder(
        builder: (context, orientation) {
          if (_lastOrientation != null && _lastOrientation != orientation) {
            final oldCtrl = _pageCtrl;
            _pageCtrl = PageController(initialPage: _pageIndex);
            WidgetsBinding.instance.addPostFrameCallback((_) => oldCtrl.dispose());
          }
          _lastOrientation = orientation;
          final isLandscape = orientation == Orientation.landscape;
          return Container(
            decoration: const BoxDecoration(gradient: AppColors.cobaltGradient),
            child: SafeArea(
              bottom: false,
              child: isLandscape ? _buildLandscape() : _buildPortrait(),
            ),
          );
        },
      ),
    );
  }

  Widget _buildPortrait() {
    return Column(
      children: [
        Expanded(
          flex: 12,
          child: Stack(
            children: [
              const Positioned.fill(child: _SkylineBackdrop()),
              Padding(
                padding: const EdgeInsets.fromLTRB(22, 16, 22, 12),
                child: Column(
                  children: [
                    const AntarKotaLogo(light: true, height: 34),
                    const SizedBox(height: 10),
                    Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 12,
                        vertical: 5,
                      ),
                      decoration: BoxDecoration(
                        color: Colors.white.withValues(alpha: 0.14),
                        borderRadius: BorderRadius.circular(999),
                      ),
                      child: const Text(
                        'Makanan • Minuman • Pasar • Paket • Barang',
                        textAlign: TextAlign.center,
                        style: TextStyle(
                          fontSize: 11.5,
                          fontWeight: FontWeight.w700,
                          color: Colors.white,
                        ),
                      ),
                    ),
                    const SizedBox(height: 14),
                    Expanded(
                      child: Center(
                        child: Image.asset(
                          'assets/images/hero-courier-mascot.png',
                          fit: BoxFit.contain,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
        Expanded(
          flex: 10,
          child: _buildWhiteSheet(),
        ),
      ],
    );
  }

  Widget _buildLandscape() {
    return Row(
      children: [
        Expanded(
          child: Stack(
            children: [
              const Positioned.fill(child: _SkylineBackdrop()),
              Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const AntarKotaLogo(light: true, height: 30),
                    const SizedBox(height: 12),
                    Expanded(
                      child: Center(
                        child: Image.asset(
                          'assets/images/hero-courier-mascot.png',
                          fit: BoxFit.contain,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
        Expanded(
          child: ClipRRect(
            borderRadius:
                const BorderRadius.horizontal(left: Radius.circular(32)),
            child: _buildWhiteSheet(isLandscape: true),
          ),
        ),
      ],
    );
  }

  Widget _buildWhiteSheet({bool isLandscape = false}) {
    final bottomInset = MediaQuery.paddingOf(context).bottom;
    return Container(
      width: double.infinity,
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: isLandscape
            ? BorderRadius.zero
            : const BorderRadius.vertical(top: Radius.circular(36)),
        boxShadow: AppColors.floatingShadow,
      ),
      padding: EdgeInsets.fromLTRB(
        24,
        isLandscape ? 14 : 24,
        24,
        (isLandscape ? 12 : 20) + bottomInset,
      ),
      child: Column(
        children: [
          Expanded(
            child: PageView.builder(
              controller: _pageCtrl,
              itemCount: _slides.length,
              onPageChanged: (idx) => setState(() => _pageIndex = idx),
              itemBuilder: (context, idx) {
                final slide = _slides[idx];
                return Center(
                  child: SingleChildScrollView(
                    child: Column(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text(
                          slide.title,
                          textAlign: TextAlign.center,
                          style: TextStyle(
                            fontSize: isLandscape ? 17.5 : 22,
                            fontWeight: FontWeight.w800,
                            color: AppColors.inkPrimary,
                            height: 1.22,
                          ),
                        ),
                        SizedBox(height: isLandscape ? 6 : 10),
                        Text(
                          slide.subtitle,
                          textAlign: TextAlign.center,
                          style: TextStyle(
                            fontSize: isLandscape ? 12.5 : 13.5,
                            fontWeight: FontWeight.w500,
                            color: AppColors.inkSecondary,
                            height: isLandscape ? 1.38 : 1.5,
                          ),
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
          ),
          SizedBox(height: isLandscape ? 6 : 10),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: List.generate(_slides.length, (i) {
              final active = i == _pageIndex;
              return AnimatedContainer(
                duration: const Duration(milliseconds: 220),
                margin: const EdgeInsets.symmetric(horizontal: 4),
                height: 8,
                width: active ? 26 : 8,
                decoration: BoxDecoration(
                  color: active ? AppColors.primary : const Color(0xFFCBD5E1),
                  borderRadius: BorderRadius.circular(999),
                ),
              );
            }),
          ),
          SizedBox(height: isLandscape ? 10 : 18),
          SizedBox(
            width: double.infinity,
            height: isLandscape ? 48 : 54,
            child: ElevatedButton(
              onPressed: () {
                if (_pageIndex < _slides.length - 1) {
                  _pageCtrl.nextPage(
                    duration: const Duration(milliseconds: 260),
                    curve: Curves.easeOut,
                  );
                } else {
                  _complete();
                }
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.inkPrimary,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(999),
                ),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Text(
                    _pageIndex < _slides.length - 1
                        ? 'Lanjutkan'
                        : 'Mulai Sekarang',
                    style: const TextStyle(
                      fontSize: 15.5,
                      fontWeight: FontWeight.w800,
                    ),
                  ),
                  const SizedBox(width: 8),
                  const Icon(LucideIcons.arrowRight, size: 18),
                ],
              ),
            ),
          ),
          if (_pageIndex < _slides.length - 1)
            TextButton(
              onPressed: _complete,
              child: const Text(
                'Lewati ke Masuk',
                style: TextStyle(
                  fontSize: 13,
                  fontWeight: FontWeight.w700,
                  color: AppColors.inkSecondary,
                ),
              ),
            ),
        ],
      ),
    );
  }
}

class _SkylineBackdrop extends StatelessWidget {
  const _SkylineBackdrop();

  @override
  Widget build(BuildContext context) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.end,
      mainAxisAlignment: MainAxisAlignment.spaceEvenly,
      children: [
        _tower(44, 0.48),
        _tower(54, 0.66),
        _tower(38, 0.42),
        const Spacer(),
        _tower(48, 0.58),
        _tower(56, 0.45),
      ],
    );
  }

  Widget _tower(double width, double heightFactor) {
    return FractionallySizedBox(
      heightFactor: heightFactor,
      alignment: Alignment.bottomCenter,
      child: Container(
        width: width,
        margin: const EdgeInsets.symmetric(horizontal: 4),
        decoration: BoxDecoration(
          color: Colors.white.withValues(alpha: 0.08),
          borderRadius: const BorderRadius.vertical(top: Radius.circular(10)),
        ),
      ),
    );
  }
}
