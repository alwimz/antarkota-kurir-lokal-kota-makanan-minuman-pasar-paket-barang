import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../../domain/models/user_models.dart';
import 'customer_home_tab.dart';
import 'customer_orders_tab.dart';
import 'customer_profile_tab.dart';
import 'order_tracking_tab.dart';
import 'order_wizard_screen.dart';
import 'saved_addresses_sheet.dart';

class CustomerShell extends StatefulWidget {
  const CustomerShell({
    super.key,
    required this.deps,
    required this.session,
    required this.onLogout,
  });

  final AppDependencies deps;
  final AuthSession session;
  final VoidCallback onLogout;

  @override
  State<CustomerShell> createState() => _CustomerShellState();
}

class _CustomerShellState extends State<CustomerShell> {
  int _tabIndex = 0;
  OrderModel? _trackedOrder;

  Future<void> _openWizard(
    String serviceType, {
    String? merchantName,
    List<OrderItemModel>? prefilledItems,
    int? estimatedCost,
  }) async {
    final created = await Navigator.of(context).push<OrderModel>(
      MaterialPageRoute<OrderModel>(
        builder: (ctx) => OrderWizardScreen(
          deps: widget.deps,
          session: widget.session,
          initialServiceType: serviceType,
          initialMerchantName: merchantName,
          initialItems: prefilledItems,
          initialEstimatedCost: estimatedCost,
          onOrderCreated: (order) => Navigator.of(ctx).pop(order),
        ),
      ),
    );
    if (created != null && mounted) {
      setState(() {
        _trackedOrder = created;
        _tabIndex = 2;
      });
    }
  }

  void _openTrackingDetail(OrderModel order) {
    Navigator.of(context).push(
      MaterialPageRoute<void>(
        builder: (_) => OrderTrackingScreen(
          deps: widget.deps,
          session: widget.session,
          initialOrder: order,
          showBackButton: true,
          onCreateOrder: () {
            Navigator.of(context).pop();
            _openWizard('makanan');
          },
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final pages = [
      CustomerHomeTab(
        deps: widget.deps,
        session: widget.session,
        onOpenWizard: _openWizard,
        onTrackOrder: _openTrackingDetail,
        onOpenProfileTab: () => setState(() => _tabIndex = 3),
        onManageAddresses: () {
          Navigator.of(context).push(
            MaterialPageRoute<void>(
              builder: (_) => SavedAddressesScreen(deps: widget.deps),
            ),
          );
        },
      ),
      CustomerOrdersTab(
        deps: widget.deps,
        onSelectOrder: _openTrackingDetail,
        onCreateOrder: (svc) => _openWizard(svc),
      ),
      OrderTrackingScreen(
        deps: widget.deps,
        session: widget.session,
        initialOrder: _trackedOrder,
        showBackButton: false,
        onCreateOrder: () => _openWizard('makanan'),
      ),
      CustomerProfileTab(
        deps: widget.deps,
        session: widget.session,
        onGoOrders: () => setState(() => _tabIndex = 1),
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
              icon: Icon(LucideIcons.house),
              selectedIcon: Icon(LucideIcons.house, color: AppColors.primary),
              label: 'Beranda',
            ),
            NavigationDestination(
              icon: Icon(LucideIcons.clipboardList),
              selectedIcon: Icon(
                LucideIcons.clipboardList,
                color: AppColors.primary,
              ),
              label: 'Pesanan',
            ),
            NavigationDestination(
              icon: Icon(LucideIcons.mapPin),
              selectedIcon: Icon(LucideIcons.mapPin, color: AppColors.primary),
              label: 'Lacak',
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
