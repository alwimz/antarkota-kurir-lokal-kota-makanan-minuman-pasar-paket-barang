import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../core/app_theme.dart';

class InteractiveCityRouteMap extends StatelessWidget {
  const InteractiveCityRouteMap({
    super.key,
    required this.originLabel,
    required this.destinationLabel,
    required this.status,
    required this.distanceKm,
  });

  final String originLabel;
  final String destinationLabel;
  final String status;
  final double distanceKm;

  double get _progress {
    switch (status) {
      case 'menunggu_kurir':
        return 0.08;
      case 'menuju_jemput':
        return 0.30;
      case 'belanja_diambil':
        return 0.54;
      case 'dalam_pengantaran':
        return 0.78;
      case 'selesai':
        return 0.98;
      default:
        return 0.16;
    }
  }

  String _buildMapSvg(double w, double h) {
    final ox = w * 0.22;
    final oy = h * 0.66;
    final cx = w * 0.48;
    final cy = h * 0.30;
    final dx = w * 0.78;
    final dy = h * 0.32;

    return '''
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 $w $h" width="$w" height="$h">
  <defs>
    <linearGradient id="routeGrad" x1="0%" y1="100%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="#1D4ED8"/>
      <stop offset="100%" stop-color="#F97316"/>
    </linearGradient>
  </defs>
  <rect width="$w" height="$h" fill="#EFF3F9"/>
  <rect x="${w * 0.06}" y="${h * 0.14}" width="${w * 0.24}" height="${h * 0.22}" rx="18" fill="#D8F3DC"/>
  <rect x="${w * 0.64}" y="${h * 0.56}" width="${w * 0.28}" height="${h * 0.26}" rx="22" fill="#D8F3DC"/>
  <rect x="${w * 0.34}" y="${h * 0.12}" width="${w * 0.22}" height="${h * 0.14}" rx="10" fill="#E2E8F0"/>
  <rect x="${w * 0.08}" y="${h * 0.44}" width="${w * 0.16}" height="${h * 0.18}" rx="10" fill="#E2E8F0"/>
  <rect x="${w * 0.36}" y="${h * 0.48}" width="${w * 0.20}" height="${h * 0.20}" rx="10" fill="#E2E8F0"/>
  <rect x="${w * 0.64}" y="${h * 0.14}" width="${w * 0.24}" height="${h * 0.16}" rx="10" fill="#E2E8F0"/>
  <path d="M 0 ${h * 0.85} Q ${w * 0.45} ${h * 0.68} $w ${h * 0.82}" stroke="#BFDBFE" stroke-width="14" stroke-linecap="round" fill="none"/>
  <path d="M 0 ${h * 0.38} L $w ${h * 0.40} M ${w * 0.30} 0 L ${w * 0.32} $h M ${w * 0.60} 0 L ${w * 0.62} $h" stroke="#CBD5E1" stroke-width="10" fill="none"/>
  <path d="M 0 ${h * 0.38} L $w ${h * 0.40} M ${w * 0.30} 0 L ${w * 0.32} $h M ${w * 0.60} 0 L ${w * 0.62} $h" stroke="#FFFFFF" stroke-width="7.5" fill="none"/>
  <path d="M $ox $oy Q $cx $cy $dx $dy" stroke="#FDBA74" stroke-width="5" stroke-dasharray="8 6" stroke-linecap="round" fill="none"/>
  <path d="M $ox $oy Q $cx $cy $dx $dy" stroke="url(#routeGrad)" stroke-width="5.5" stroke-linecap="round" fill="none" opacity="0.88"/>
  <circle cx="$ox" cy="$oy" r="10" fill="#FFFFFF"/>
  <circle cx="$ox" cy="$oy" r="6.5" fill="#1D4ED8"/>
</svg>
''';
  }

  @override
  Widget build(BuildContext context) {
    return LayoutBuilder(
      builder: (context, constraints) {
        final w = constraints.maxWidth;
        final h = constraints.maxHeight;
        final originPoint = Offset(w * 0.22, h * 0.66);
        final controlPoint = Offset(w * 0.48, h * 0.30);
        final destPoint = Offset(w * 0.78, h * 0.32);
        final courierPos =
            _quadBezier(originPoint, controlPoint, destPoint, _progress);

        return Stack(
          children: [
            Positioned.fill(
              child: SvgPicture.string(
                _buildMapSvg(w, h),
                fit: BoxFit.cover,
              ),
            ),
            Positioned(
              left: (originPoint.dx - 28).clamp(8, w - 140),
              top: (originPoint.dy + 14).clamp(8, h - 42),
              child: _MapZoneTag(
                icon: LucideIcons.store,
                label: originLabel.replaceFirst('Kecamatan ', ''),
                color: AppColors.primary,
              ),
            ),
            Positioned(
              left: destPoint.dx - 18,
              top: destPoint.dy - 40,
              child: Container(
                width: 36,
                height: 36,
                decoration: BoxDecoration(
                  gradient: AppColors.orangeGradient,
                  shape: BoxShape.circle,
                  boxShadow: AppColors.floatingShadow,
                  border: Border.all(color: Colors.white, width: 2.5),
                ),
                child: const Icon(
                  LucideIcons.mapPin,
                  color: Colors.white,
                  size: 18,
                ),
              ),
            ),
            Positioned(
              left: (destPoint.dx - 55).clamp(8, w - 135),
              top: (destPoint.dy + 8).clamp(8, h - 42),
              child: _MapZoneTag(
                icon: LucideIcons.flag,
                label: destinationLabel.replaceFirst('Kecamatan ', ''),
                color: AppColors.secondaryDeep,
              ),
            ),
            AnimatedPositioned(
              duration: const Duration(milliseconds: 500),
              curve: Curves.easeOutCubic,
              left: courierPos.dx - 22,
              top: courierPos.dy - 22,
              child: Container(
                width: 44,
                height: 44,
                decoration: BoxDecoration(
                  color: AppColors.primaryDeep,
                  shape: BoxShape.circle,
                  border: Border.all(color: Colors.white, width: 3),
                  boxShadow: AppColors.floatingShadow,
                ),
                child: const Icon(
                  LucideIcons.bike,
                  color: Colors.white,
                  size: 20,
                ),
              ),
            ),
            Positioned(
              right: 16,
              top: 16,
              child: Container(
                padding:
                    const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
                decoration: BoxDecoration(
                  color: Colors.white.withValues(alpha: 0.94),
                  borderRadius: BorderRadius.circular(999),
                  boxShadow: AppColors.cardShadow,
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(
                      LucideIcons.navigation,
                      size: 14,
                      color: AppColors.primary,
                    ),
                    const SizedBox(width: 6),
                    Text(
                      '${distanceKm.toStringAsFixed(1)} km',
                      style: const TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w800,
                        color: AppColors.inkPrimary,
                      ).merge(AppFormat.tabular),
                    ),
                  ],
                ),
              ),
            ),
          ],
        );
      },
    );
  }

  Offset _quadBezier(Offset p0, Offset p1, Offset p2, double t) {
    final u = 1 - t;
    return Offset(
      u * u * p0.dx + 2 * u * t * p1.dx + t * t * p2.dx,
      u * u * p0.dy + 2 * u * t * p1.dy + t * t * p2.dy,
    );
  }
}

class _MapZoneTag extends StatelessWidget {
  const _MapZoneTag({
    required this.icon,
    required this.label,
    required this.color,
  });

  final IconData icon;
  final String label;
  final Color color;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 5),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.95),
        borderRadius: BorderRadius.circular(999),
        boxShadow: AppColors.cardShadow,
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 12, color: color),
          const SizedBox(width: 5),
          ConstrainedBox(
            constraints: const BoxConstraints(maxWidth: 96),
            child: Text(
              label,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                fontSize: 11,
                fontWeight: FontWeight.w700,
                color: AppColors.inkPrimary,
              ),
            ),
          ),
        ],
      ),
    );
  }
}
