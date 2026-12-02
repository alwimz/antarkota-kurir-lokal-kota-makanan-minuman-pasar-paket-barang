import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';

class AuthRoleSwitcher extends StatelessWidget {
  const AuthRoleSwitcher({
    super.key,
    required this.isCourierRoleTab,
    required this.onChanged,
  });

  final bool isCourierRoleTab;
  final ValueChanged<bool> onChanged;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(4),
      decoration: BoxDecoration(
        color: AppColors.surfaceMuted,
        borderRadius: BorderRadius.circular(999),
      ),
      child: Row(
        children: [
          Expanded(
            child: GestureDetector(
              onTap: () => onChanged(false),
              child: AnimatedContainer(
                duration: const Duration(milliseconds: 200),
                padding:
                    const EdgeInsets.symmetric(vertical: 11, horizontal: 6),
                decoration: BoxDecoration(
                  color: !isCourierRoleTab ? AppColors.primary : Colors.transparent,
                  borderRadius: BorderRadius.circular(999),
                ),
                child: FittedBox(
                  fit: BoxFit.scaleDown,
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Icon(
                        LucideIcons.shoppingBag,
                        size: 16,
                        color: !isCourierRoleTab
                            ? Colors.white
                            : AppColors.inkSecondary,
                      ),
                      const SizedBox(width: 6),
                      Text(
                        'Pelanggan',
                        maxLines: 1,
                        style: TextStyle(
                          fontSize: 13.5,
                          fontWeight: FontWeight.w700,
                          color: !isCourierRoleTab
                              ? Colors.white
                              : AppColors.inkSecondary,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
          ),
          Expanded(
            child: GestureDetector(
              onTap: () => onChanged(true),
              child: AnimatedContainer(
                duration: const Duration(milliseconds: 200),
                padding:
                    const EdgeInsets.symmetric(vertical: 11, horizontal: 6),
                decoration: BoxDecoration(
                  color: isCourierRoleTab
                      ? AppColors.secondaryDeep
                      : Colors.transparent,
                  borderRadius: BorderRadius.circular(999),
                ),
                child: FittedBox(
                  fit: BoxFit.scaleDown,
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Icon(
                        LucideIcons.bike,
                        size: 16,
                        color: isCourierRoleTab
                            ? Colors.white
                            : AppColors.inkSecondary,
                      ),
                      const SizedBox(width: 6),
                      Text(
                        'Mitra Kurir',
                        maxLines: 1,
                        style: TextStyle(
                          fontSize: 13.5,
                          fontWeight: FontWeight.w700,
                          color: isCourierRoleTab
                              ? Colors.white
                              : AppColors.inkSecondary,
                        ),
                      ),
                    ],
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
