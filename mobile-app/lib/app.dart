import 'dart:async';
import 'package:flutter/material.dart';
import 'core/app_dependencies.dart';
import 'core/app_theme.dart';
import 'core/responsive_shell.dart';
import 'core/secure_token_storage.dart';
import 'domain/models/user_models.dart';
import 'presentation/screens/auth/auth_screen.dart';
import 'presentation/screens/auth/courier_pending_screen.dart';
import 'presentation/screens/courier/courier_shell.dart';
import 'presentation/screens/customer/customer_shell.dart';
import 'presentation/screens/onboarding_screen.dart';
import 'presentation/widgets/antarkota_widgets.dart';

class AntarKotaApp extends StatelessWidget {
  const AntarKotaApp({
    super.key,
    this.dependencies,
    this.skipBootstrap = false,
  });

  final AppDependencies? dependencies;
  final bool skipBootstrap;

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'AntarKota',
      debugShowCheckedModeBanner: false,
      theme: AppTheme.lightTheme,
      builder: (context, child) {
        return ResponsivePhoneShell(
          child: child ?? const SizedBox.shrink(),
        );
      },
      home: _AppRoot(
        deps: dependencies ?? AppDependencies(),
        skipBootstrap: skipBootstrap,
      ),
    );
  }
}

class _AppRoot extends StatefulWidget {
  const _AppRoot({
    required this.deps,
    required this.skipBootstrap,
  });

  final AppDependencies deps;
  final bool skipBootstrap;

  @override
  State<_AppRoot> createState() => _AppRootState();
}

class _AppRootState extends State<_AppRoot> {
  bool _bootstrapping = true;
  bool _showOnboarding = true;
  AuthSession? _session;
  String? _authBanner;

  @override
  void initState() {
    super.initState();
    widget.deps.api.setUnauthorizedHandler(() {
      if (!mounted) return;
      setState(() {
        _session = null;
        _showOnboarding = false;
        _authBanner = 'Sesi Anda telah berakhir. Silakan masuk kembali.';
      });
    });

    if (widget.skipBootstrap) {
      _bootstrapping = false;
    } else {
      _bootstrap();
    }
  }

  Future<void> _bootstrap() async {
    try {
      final seenOnboarding = await SecureTokenStorage.hasSeenOnboarding();
      final token = await SecureTokenStorage.readToken();
      if (!mounted) return;

      if (token != null && token.isNotEmpty) {
        try {
          final me = await widget.deps.auth
              .fetchMe()
              .timeout(const Duration(seconds: 6));
          if (!mounted) return;
          setState(() {
            _session = me;
            _showOnboarding = false;
            _bootstrapping = false;
          });
          return;
        } catch (_) {
          await SecureTokenStorage.clearToken();
        }
      }

      if (!mounted) return;
      setState(() {
        _showOnboarding = !seenOnboarding;
        _bootstrapping = false;
      });
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _showOnboarding = true;
        _bootstrapping = false;
      });
    }
  }

  Future<void> _logout() async {
    await widget.deps.auth.logout();
    if (!mounted) return;
    setState(() {
      _session = null;
      _showOnboarding = false;
      _authBanner = null;
    });
  }

  @override
  Widget build(BuildContext context) {
    return AnimatedSwitcher(
      duration: const Duration(milliseconds: 240),
      child: _buildCurrentScreen(),
    );
  }

  Widget _buildCurrentScreen() {
    if (_bootstrapping) {
      return const Scaffold(
        backgroundColor: AppColors.primaryDeep,
        body: SafeArea(
          child: Center(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                AntarKotaLogo(light: true, height: 42),
                SizedBox(height: 18),
                SizedBox(
                  width: 28,
                  height: 28,
                  child: CircularProgressIndicator(
                    strokeWidth: 2.8,
                    color: Colors.white,
                  ),
                ),
              ],
            ),
          ),
        ),
      );
    }

    final session = _session;
    if (session != null) {
      if (session.user.isCustomer) {
        return CustomerShell(
          key: ValueKey('customer_${session.user.id}'),
          deps: widget.deps,
          session: session,
          onLogout: _logout,
        );
      }

      if (session.user.isCourier) {
        final active = session.courierProfile?.isActive ?? false;
        if (!active) {
          return CourierPendingScreen(
            key: ValueKey('courier_pending_${session.user.id}'),
            deps: widget.deps,
            session: session,
            onSessionUpdated: (updated) => setState(() => _session = updated),
            onLogout: _logout,
          );
        }
        return CourierShell(
          key: ValueKey('courier_${session.user.id}'),
          deps: widget.deps,
          session: session,
          onSessionUpdated: (updated) => setState(() => _session = updated),
          onLogout: _logout,
        );
      }

      return _AdminMobileNotice(onLogout: _logout);
    }

    if (_showOnboarding) {
      return OnboardingScreen(
        key: const ValueKey('onboarding'),
        onGetStarted: () => setState(() => _showOnboarding = false),
      );
    }

    return AuthScreen(
      key: const ValueKey('auth'),
      deps: widget.deps,
      initialBanner: _authBanner,
      onAuthenticated: (authSession) {
        setState(() {
          _session = authSession;
          _showOnboarding = false;
          _authBanner = null;
        });
      },
    );
  }
}

class _AdminMobileNotice extends StatelessWidget {
  const _AdminMobileNotice({required this.onLogout});

  final VoidCallback onLogout;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.canvas,
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Center(
            child: LayeredCard(
              padding: const EdgeInsets.all(22),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  const AntarKotaLogo(height: 36),
                  const SizedBox(height: 18),
                  const Text(
                    'Akun Admin Kota Terdeteksi',
                    style: TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.w800,
                    ),
                  ),
                  const SizedBox(height: 8),
                  const Text(
                    'Pengelolaan kota, Live Dispatch, dan Approval Keuangan diakses melalui Web Admin Pusat (/admin/dashboard).',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      fontSize: 13.5,
                      color: AppColors.inkSecondary,
                    ),
                  ),
                  const SizedBox(height: 18),
                  SizedBox(
                    width: double.infinity,
                    height: 48,
                    child: ElevatedButton(
                      onPressed: onLogout,
                      child: const Text('Masuk dengan Akun Pelanggan / Kurir'),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}
