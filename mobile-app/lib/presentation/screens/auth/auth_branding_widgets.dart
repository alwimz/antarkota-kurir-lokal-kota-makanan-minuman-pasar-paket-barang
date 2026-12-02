import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../widgets/antarkota_widgets.dart';

class AuthCurvedBackdrop extends StatelessWidget {
  const AuthCurvedBackdrop({
    super.key,
    required this.height,
  });

  final double height;

  @override
  Widget build(BuildContext context) {
    return Container(
      height: height,
      decoration: const BoxDecoration(
        gradient: AppColors.cobaltGradient,
        borderRadius: BorderRadius.vertical(bottom: Radius.circular(32)),
        boxShadow: AppColors.floatingShadow,
      ),
      clipBehavior: Clip.antiAlias,
      child: Stack(
        children: [
          Positioned(
            top: -36,
            right: -28,
            child: Container(
              width: 148,
              height: 148,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: Colors.white.withValues(alpha: 0.08),
              ),
            ),
          ),
          Positioned(
            bottom: -44,
            left: -24,
            child: Container(
              width: 126,
              height: 126,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: AppColors.secondary.withValues(alpha: 0.16),
              ),
            ),
          ),
          const Positioned.fill(child: AuthSkylineSilhouette()),
        ],
      ),
    );
  }
}

class AuthSkylineSilhouette extends StatelessWidget {
  const AuthSkylineSilhouette({super.key});

  @override
  Widget build(BuildContext context) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.end,
      mainAxisAlignment: MainAxisAlignment.spaceEvenly,
      children: [
        _tower(36, 0.36),
        _tower(46, 0.52),
        _tower(30, 0.30),
        const Spacer(),
        _tower(42, 0.48),
        _tower(50, 0.34),
      ],
    );
  }

  Widget _tower(double width, double heightFactor) {
    return FractionallySizedBox(
      heightFactor: heightFactor,
      alignment: Alignment.bottomCenter,
      child: Container(
        width: width,
        margin: const EdgeInsets.symmetric(horizontal: 3),
        decoration: BoxDecoration(
          color: Colors.white.withValues(alpha: 0.06),
          borderRadius: const BorderRadius.vertical(top: Radius.circular(8)),
        ),
      ),
    );
  }
}

class AuthHeaderPill extends StatelessWidget {
  const AuthHeaderPill({super.key, required this.text});

  final String text;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.16),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            width: 7,
            height: 7,
            decoration: const BoxDecoration(
              color: AppColors.secondary,
              shape: BoxShape.circle,
            ),
          ),
          const SizedBox(width: 6),
          Text(
            text,
            style: const TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w700,
              color: Colors.white,
            ),
          ),
        ],
      ),
    );
  }
}

class AuthPortraitHeaderContent extends StatelessWidget {
  const AuthPortraitHeaderContent({
    super.key,
    required this.badge,
    required this.title,
    required this.subtitle,
  });

  final String badge;
  final String title;
  final String subtitle;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 20),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Flexible(
                child: FittedBox(
                  fit: BoxFit.scaleDown,
                  alignment: Alignment.centerLeft,
                  child: AntarKotaLogo(light: true, height: 32),
                ),
              ),
              const SizedBox(width: 8),
              AuthHeaderPill(text: badge),
            ],
          ),
          const SizedBox(height: 14),
          Text(
            title,
            style: const TextStyle(
              fontSize: 22,
              fontWeight: FontWeight.w800,
              color: Colors.white,
              letterSpacing: -0.3,
              height: 1.2,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            subtitle,
            style: TextStyle(
              fontSize: 12.5,
              fontWeight: FontWeight.w500,
              color: Colors.white.withValues(alpha: 0.86),
              height: 1.38,
            ),
          ),
        ],
      ),
    );
  }
}

class AuthLandscapeBrandingPanel extends StatelessWidget {
  const AuthLandscapeBrandingPanel({
    super.key,
    required this.width,
    required this.badge,
    required this.title,
    required this.subtitle,
  });

  final double width;
  final String badge;
  final String title;
  final String subtitle;

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      width: width,
      child: Container(
        decoration: const BoxDecoration(
          gradient: AppColors.cobaltGradient,
          borderRadius: BorderRadius.horizontal(right: Radius.circular(28)),
          boxShadow: AppColors.floatingShadow,
        ),
        clipBehavior: Clip.antiAlias,
        child: Stack(
          children: [
            const Positioned.fill(child: AuthSkylineSilhouette()),
            SafeArea(
              right: false,
              child: SingleChildScrollView(
                padding: const EdgeInsets.fromLTRB(20, 18, 18, 18),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const FittedBox(
                      fit: BoxFit.scaleDown,
                      alignment: Alignment.centerLeft,
                      child: AntarKotaLogo(light: true, height: 30),
                    ),
                    const SizedBox(height: 12),
                    AuthHeaderPill(text: badge),
                    const SizedBox(height: 12),
                    Text(
                      title,
                      style: const TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.w800,
                        color: Colors.white,
                        height: 1.2,
                      ),
                    ),
                    const SizedBox(height: 6),
                    Text(
                      subtitle,
                      style: TextStyle(
                        fontSize: 12.5,
                        fontWeight: FontWeight.w500,
                        color: Colors.white.withValues(alpha: 0.86),
                        height: 1.4,
                      ),
                    ),
                    const SizedBox(height: 16),
                    const _LandscapeBullet(
                      icon: LucideIcons.navigation,
                      label: 'Lacak Live Real-Time',
                    ),
                    const SizedBox(height: 8),
                    const _LandscapeBullet(
                      icon: LucideIcons.shieldCheck,
                      label: 'Aman dengan PIN 4-Digit',
                    ),
                    const SizedBox(height: 8),
                    const _LandscapeBullet(
                      icon: LucideIcons.wallet,
                      label: 'Tarif Haversine Transparan',
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _LandscapeBullet extends StatelessWidget {
  const _LandscapeBullet({required this.icon, required this.label});

  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Container(
          width: 26,
          height: 26,
          decoration: BoxDecoration(
            color: Colors.white.withValues(alpha: 0.14),
            borderRadius: BorderRadius.circular(8),
          ),
          child: Icon(icon, size: 14, color: Colors.white),
        ),
        const SizedBox(width: 9),
        Expanded(
          child: Text(
            label,
            style: TextStyle(
              fontSize: 12,
              fontWeight: FontWeight.w600,
              color: Colors.white.withValues(alpha: 0.92),
            ),
          ),
        ),
      ],
    );
  }
}

class AuthTrustHighlightsCard extends StatelessWidget {
  const AuthTrustHighlightsCard({super.key});

  @override
  Widget build(BuildContext context) {
    return LayeredCard(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 13),
      child: Column(
        children: [
          const Row(
            children: [
              Expanded(
                child: _TrustMiniItem(
                  icon: LucideIcons.navigation,
                  iconColor: AppColors.primary,
                  bgColor: AppColors.primarySoft,
                  title: 'Lacak Live',
                  subtitle: 'Posisi kurir',
                ),
              ),
              SizedBox(width: 8),
              Expanded(
                child: _TrustMiniItem(
                  icon: LucideIcons.shieldCheck,
                  iconColor: AppColors.mint,
                  bgColor: AppColors.mintSoft,
                  title: 'PIN 4-Digit',
                  subtitle: 'Serah terima',
                ),
              ),
              SizedBox(width: 8),
              Expanded(
                child: _TrustMiniItem(
                  icon: LucideIcons.wallet,
                  iconColor: AppColors.secondaryDeep,
                  bgColor: AppColors.secondarySoft,
                  title: 'Tarif Jelas',
                  subtitle: 'Antar zona',
                ),
              ),
            ],
          ),
          const SizedBox(height: 11),
          Container(height: 1, color: AppColors.surfaceMuted),
          const SizedBox(height: 10),
          FittedBox(
            fit: BoxFit.scaleDown,
            child: Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                for (var i = 0; i < AppServiceMeta.all.length; i++) ...[
                  if (i > 0) const SizedBox(width: 5),
                  _ServiceMiniChip(svc: AppServiceMeta.all[i]),
                ],
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _ServiceMiniChip extends StatelessWidget {
  const _ServiceMiniChip({required this.svc});

  final ServiceVisualMeta svc;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4.5),
      decoration: BoxDecoration(
        color: svc.softBgColor,
        borderRadius: BorderRadius.circular(999),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(svc.icon, size: 12, color: svc.accentColor),
          const SizedBox(width: 4),
          Text(
            svc.label,
            style: TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w700,
              color: svc.accentColor,
            ),
          ),
        ],
      ),
    );
  }
}

class _TrustMiniItem extends StatelessWidget {
  const _TrustMiniItem({
    required this.icon,
    required this.iconColor,
    required this.bgColor,
    required this.title,
    required this.subtitle,
  });

  final IconData icon;
  final Color iconColor;
  final Color bgColor;
  final String title;
  final String subtitle;

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Container(
          width: 32,
          height: 32,
          decoration: BoxDecoration(
            color: bgColor,
            borderRadius: BorderRadius.circular(10),
          ),
          child: Icon(icon, size: 16, color: iconColor),
        ),
        const SizedBox(height: 6),
        Text(
          title,
          maxLines: 1,
          overflow: TextOverflow.ellipsis,
          style: const TextStyle(
            fontSize: 11.5,
            fontWeight: FontWeight.w800,
            color: AppColors.inkPrimary,
          ),
        ),
        Text(
          subtitle,
          maxLines: 1,
          overflow: TextOverflow.ellipsis,
          style: const TextStyle(
            fontSize: 10.5,
            fontWeight: FontWeight.w600,
            color: AppColors.inkMuted,
          ),
        ),
      ],
    );
  }
}
