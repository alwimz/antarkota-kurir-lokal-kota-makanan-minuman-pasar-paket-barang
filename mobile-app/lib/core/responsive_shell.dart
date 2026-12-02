import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'app_theme.dart';

class ResponsivePhoneShell extends StatelessWidget {
  const ResponsivePhoneShell({
    super.key,
    required this.child,
  });

  final Widget child;

  @override
  Widget build(BuildContext context) {
    return LayoutBuilder(
      builder: (context, constraints) {
        final isWideDesktopWeb =
            kIsWeb && constraints.maxWidth >= 900 && constraints.maxHeight >= 560;
        if (!isWideDesktopWeb) {
          return child;
        }

        return Container(
          decoration: const BoxDecoration(gradient: AppColors.backdropGradient),
          alignment: Alignment.center,
          padding: const EdgeInsets.symmetric(vertical: 20, horizontal: 16),
          child: Container(
            constraints: const BoxConstraints(maxWidth: 430, maxHeight: 880),
            decoration: BoxDecoration(
              color: AppColors.canvas,
              borderRadius: BorderRadius.circular(36),
              boxShadow: const [
                BoxShadow(
                  color: Color(0x66020617),
                  blurRadius: 48,
                  offset: Offset(0, 24),
                ),
              ],
            ),
            clipBehavior: Clip.antiAlias,
            child: child,
          ),
        );
      },
    );
  }
}
