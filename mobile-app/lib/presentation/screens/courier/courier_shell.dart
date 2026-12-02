import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/user_models.dart';
import 'courier_active_tab.dart';
import 'courier_pool_tab.dart';
import 'courier_profile_tab.dart';
import 'courier_wallet_tab.dart';

class CourierShell extends StatefulWidget {
  const CourierShell({
    super.key,
    required this.deps,
    required this.session,
    required this.onSessionUpdated,
    required this.onLogout,
  });

  final AppDependencies deps;
  final AuthSession session;
  final ValueChanged<AuthSession> onSessionUpdated;
  final VoidCallback onLogout;

  @override
  State<CourierShell> createState() => _CourierShellState();
}

class _CourierShellState extends State<CourierShell> {
  int _tabIndex = 0;
  int _activeRefreshKey = 0;

  @override
  Widget build(BuildContext context) {
    final pages = [
      CourierPoolTab(
        deps: widget.deps,
        session: widget.session,
        onSessionUpdated: widget.onSessionUpdated,
        onOrderTaken: (_) {
          setState(() {
            _activeRefreshKey += 1;
            _tabIndex = 1;
          });
        },
        onGoWallet: () => setState(() => _tabIndex = 2),
      ),
      CourierActiveTab(
        key: ValueKey(_activeRefreshKey),
        deps: widget.deps,
        session: widget.session,
        onGoPool: () => setState(() => _tabIndex = 0),
        onOrderCompleted: () => setState(() => _tabIndex = 2),
      ),
      CourierWalletTab(deps: widget.deps),
      CourierProfileTab(
        deps: widget.deps,
        session: widget.session,
        onLogout: widget.onLogout,
      ),
    ];

    return Scaffold(
      body: SafeArea(
        top: false,
        child: IndexedStack(index: _tabIndex, children: pages),
      ),
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
          color: Colors.white,
          boxShadow: AppColors.cardShadow,
        ),
        child: NavigationBar(
          selectedIndex: _tabIndex,
          backgroundColor: Colors.white,
          indicatorColor: AppColors.primarySoft,
          onDestinationSelected: (idx) => setState(() => _tabIndex = idx),
          destinations: const [
            NavigationDestination(
              icon: Icon(LucideIcons.radar),
              selectedIcon: Icon(LucideIcons.radar, color: AppColors.primary),
              label: 'Bursa',
            ),
            NavigationDestination(
              icon: Icon(LucideIcons.bike),
              selectedIcon: Icon(LucideIcons.bike, color: AppColors.primary),
              label: 'Aktif',
            ),
            NavigationDestination(
              icon: Icon(LucideIcons.wallet),
              selectedIcon: Icon(LucideIcons.wallet, color: AppColors.primary),
              label: 'Dompet',
            ),
            NavigationDestination(
              icon: Icon(LucideIcons.user),
              selectedIcon: Icon(LucideIcons.user, color: AppColors.primary),
              label: 'Profil',
            ),
          ],
        ),
      ),
    );
  }
}
