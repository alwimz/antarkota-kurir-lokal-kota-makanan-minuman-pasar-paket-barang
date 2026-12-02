import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/user_models.dart';
import '../../../domain/models/zone_models.dart';
import '../../widgets/antarkota_widgets.dart';
import 'auth_branding_widgets.dart';
import 'auth_form_fields.dart';
import 'auth_role_switcher.dart';

enum _AuthMode { login, registerCustomer, registerCourier }

class AuthScreen extends StatefulWidget {
  const AuthScreen({
    super.key,
    required this.deps,
    required this.onAuthenticated,
    this.initialBanner,
  });

  final AppDependencies deps;
  final ValueChanged<AuthSession> onAuthenticated;
  final String? initialBanner;

  @override
  State<AuthScreen> createState() => _AuthScreenState();
}

class _AuthScreenState extends State<AuthScreen> {
  final _formKey = GlobalKey<FormState>();
  final _loginCtrl = TextEditingController();
  final _nameCtrl = TextEditingController();
  final _emailCtrl = TextEditingController();
  final _phoneCtrl = TextEditingController();
  final _passCtrl = TextEditingController();
  final _confirmPassCtrl = TextEditingController();
  final _vehicleTypeCtrl = TextEditingController();
  final _vehiclePlateCtrl = TextEditingController();

  _AuthMode _mode = _AuthMode.login;
  bool _isCourierRoleTab = false;
  bool _obscurePassword = true;
  bool _submitting = false;
  String? _errorMessage;
  Map<String, List<String>> _fieldErrors = {};

  List<ZoneModel> _zones = [];
  int? _selectedZoneId;
  bool _loadingZones = false;

  @override
  void initState() {
    super.initState();
    _errorMessage = widget.initialBanner;
    _loadZones();
  }

  @override
  void dispose() {
    _loginCtrl.dispose();
    _nameCtrl.dispose();
    _emailCtrl.dispose();
    _phoneCtrl.dispose();
    _passCtrl.dispose();
    _confirmPassCtrl.dispose();
    _vehicleTypeCtrl.dispose();
    _vehiclePlateCtrl.dispose();
    super.dispose();
  }

  Future<void> _loadZones() async {
    setState(() => _loadingZones = true);
    try {
      final zones = await widget.deps.publicRepo.fetchZones();
      if (!mounted) return;
      setState(() {
        _zones = zones;
        _selectedZoneId ??= zones.isNotEmpty ? zones.first.id : null;
        _loadingZones = false;
      });
    } catch (_) {
      if (!mounted) return;
      setState(() => _loadingZones = false);
    }
  }

  void _switchMode(_AuthMode next) {
    setState(() {
      _mode = next;
      _errorMessage = null;
      _fieldErrors = {};
      if (next == _AuthMode.registerCourier) {
        _isCourierRoleTab = true;
      } else if (next == _AuthMode.registerCustomer) {
        _isCourierRoleTab = false;
      }
    });
  }

  Future<void> _submit() async {
    setState(() {
      _errorMessage = null;
      _fieldErrors = {};
    });

    if (!(_formKey.currentState?.validate() ?? false)) return;

    if (_mode == _AuthMode.registerCourier && _selectedZoneId == null) {
      setState(() {
        _errorMessage = 'Pilih Zona Kecamatan utama Anda terlebih dahulu.';
      });
      return;
    }

    setState(() => _submitting = true);
    try {
      AuthSession session;
      switch (_mode) {
        case _AuthMode.login:
          session = await widget.deps.auth.login(
            login: _loginCtrl.text,
            password: _passCtrl.text,
          );
          break;
        case _AuthMode.registerCustomer:
          session = await widget.deps.auth.registerCustomer(
            name: _nameCtrl.text,
            email: _emailCtrl.text,
            phone: _phoneCtrl.text,
            password: _passCtrl.text,
            passwordConfirmation: _confirmPassCtrl.text,
          );
          break;
        case _AuthMode.registerCourier:
          session = await widget.deps.auth.registerCourier(
            name: _nameCtrl.text,
            email: _emailCtrl.text,
            phone: _phoneCtrl.text,
            password: _passCtrl.text,
            passwordConfirmation: _confirmPassCtrl.text,
            vehicleType: _vehicleTypeCtrl.text,
            vehiclePlate: _vehiclePlateCtrl.text,
            homeZoneId: _selectedZoneId!,
          );
          break;
      }

      if (!mounted) return;
      setState(() => _submitting = false);
      widget.onAuthenticated(session);
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() {
        _submitting = false;
        _errorMessage = e.message;
        _fieldErrors = e.fieldErrors;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _submitting = false;
        _errorMessage = 'Gagal memproses permintaan: $e';
      });
    }
  }

  String get _modeTitle {
    switch (_mode) {
      case _AuthMode.login:
        return 'Masuk ke AntarKota';
      case _AuthMode.registerCustomer:
        return 'Daftar Pelanggan Baru';
      case _AuthMode.registerCourier:
        return 'Daftar Mitra Kurir';
    }
  }

  String get _modeSubtitle {
    switch (_mode) {
      case _AuthMode.login:
        return 'Satu aplikasi untuk Pelanggan dan Mitra Kurir dalam kota.';
      case _AuthMode.registerCustomer:
        return 'Pesan makanan, minuman, pasar, paket & barang lebih praktis.';
      case _AuthMode.registerCourier:
        return 'Isi data diri & kendaraan untuk verifikasi Admin Kota.';
    }
  }

  String get _modeBadge {
    switch (_mode) {
      case _AuthMode.login:
        return '5 Layanan Kota';
      case _AuthMode.registerCustomer:
        return 'Akun Pelanggan';
      case _AuthMode.registerCourier:
        return 'Mitra Kurir';
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.canvas,
      body: LayoutBuilder(
        builder: (context, constraints) {
          final isLandscape = constraints.maxWidth >= 600 &&
              constraints.maxWidth > constraints.maxHeight;
          return isLandscape
              ? _buildLandscape(constraints.maxWidth)
              : _buildPortrait(context);
        },
      ),
    );
  }

  Widget _buildPortrait(BuildContext context) {
    final mediaPadding = MediaQuery.paddingOf(context);
    final topPad = mediaPadding.top;
    final bottomPad = mediaPadding.bottom;

    return SingleChildScrollView(
      physics: const ClampingScrollPhysics(),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Stack(
            children: [
              Positioned(
                top: 0,
                left: 0,
                right: 0,
                child: AuthCurvedBackdrop(height: topPad + 206),
              ),
              Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  SizedBox(height: topPad + 16),
                  AuthPortraitHeaderContent(
                    badge: _modeBadge,
                    title: _modeTitle,
                    subtitle: _modeSubtitle,
                  ),
                  const SizedBox(height: 16),
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 18),
                    child: _buildFormCard(),
                  ),
                ],
              ),
            ],
          ),
          Padding(
            padding: EdgeInsets.fromLTRB(18, 16, 18, bottomPad + 22),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                AuthFooterCard(
                  isLogin: _mode == _AuthMode.login,
                  onRegisterCustomer: () =>
                      _switchMode(_AuthMode.registerCustomer),
                  onRegisterCourier: () =>
                      _switchMode(_AuthMode.registerCourier),
                  onBackToLogin: () => _switchMode(_AuthMode.login),
                ),
                if (_mode == _AuthMode.login) ...[
                  const SizedBox(height: 14),
                  const AuthTrustHighlightsCard(),
                ],
                const SizedBox(height: 14),
                const Text(
                  'Kurir Lokal Kota • Transparan, Aman dengan PIN Serah Terima',
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    fontSize: 11.5,
                    fontWeight: FontWeight.w600,
                    color: AppColors.inkMuted,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildLandscape(double totalWidth) {
    final leftWidth = (totalWidth * 0.37).clamp(250.0, 340.0);
    return Row(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        AuthLandscapeBrandingPanel(
          width: leftWidth,
          badge: _modeBadge,
          title: _modeTitle,
          subtitle: _modeSubtitle,
        ),
        Expanded(
          child: SafeArea(
            left: false,
            child: SingleChildScrollView(
              padding: const EdgeInsets.fromLTRB(18, 16, 18, 20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  _buildFormCard(),
                  const SizedBox(height: 12),
                  AuthFooterCard(
                    isLogin: _mode == _AuthMode.login,
                    onRegisterCustomer: () =>
                        _switchMode(_AuthMode.registerCustomer),
                    onRegisterCourier: () =>
                        _switchMode(_AuthMode.registerCourier),
                    onBackToLogin: () => _switchMode(_AuthMode.login),
                  ),
                  const SizedBox(height: 10),
                  const Text(
                    'Kurir Lokal Kota • Transparan, Aman dengan PIN Serah Terima',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      fontSize: 11.5,
                      fontWeight: FontWeight.w600,
                      color: AppColors.inkMuted,
                    ),
                  ),
                ],
              ),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildFormCard() {
    return LayeredCard(
      padding: const EdgeInsets.all(20),
      radius: 24,
      shadows: AppColors.floatingShadow,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          if (_mode == _AuthMode.login)
            AuthRoleSwitcher(
              isCourierRoleTab: _isCourierRoleTab,
              onChanged: (v) => setState(() => _isCourierRoleTab = v),
            )
          else
            AuthCardModeHeader(
              isCourierRegister: _mode == _AuthMode.registerCourier,
            ),
          if (_errorMessage != null) ...[
            const SizedBox(height: 14),
            ErrorBanner(message: _errorMessage!),
          ],
          const SizedBox(height: 14),
          Form(
            key: _formKey,
            child: Column(
              children: [
                if (_mode == _AuthMode.login)
                  _buildField(
                    controller: _loginCtrl,
                    label: 'Email atau No. HP',
                    hint: 'contoh@email.com atau 0812...',
                    icon: LucideIcons.user,
                    errorKey: 'login',
                    validator: (v) => (v == null || v.trim().isEmpty)
                        ? 'Email atau No. HP wajib diisi'
                        : null,
                  )
                else
                  AuthIdentityRegisterFields(
                    nameController: _nameCtrl,
                    phoneController: _phoneCtrl,
                    emailController: _emailCtrl,
                    fieldErrors: _fieldErrors,
                  ),
                const SizedBox(height: 12),
                _buildField(
                  controller: _passCtrl,
                  label: 'Kata Sandi',
                  hint: 'Minimal 8 karakter',
                  icon: LucideIcons.lock,
                  obscureText: _obscurePassword,
                  errorKey: 'password',
                  suffix: IconButton(
                    onPressed: () => setState(
                      () => _obscurePassword = !_obscurePassword,
                    ),
                    icon: Icon(
                      _obscurePassword ? LucideIcons.eye : LucideIcons.eyeOff,
                      size: 18,
                      color: AppColors.inkMuted,
                    ),
                  ),
                  validator: (v) => (v == null || v.length < 8)
                      ? 'Kata sandi minimal 8 karakter'
                      : null,
                ),
                if (_mode != _AuthMode.login) ...[
                  const SizedBox(height: 12),
                  _buildField(
                    controller: _confirmPassCtrl,
                    label: 'Konfirmasi Kata Sandi',
                    hint: 'Ulangi kata sandi',
                    icon: LucideIcons.shieldCheck,
                    obscureText: _obscurePassword,
                    validator: (v) => v != _passCtrl.text
                        ? 'Konfirmasi kata sandi tidak cocok'
                        : null,
                  ),
                ],
                if (_mode == _AuthMode.registerCourier) ...[
                  const SizedBox(height: 12),
                  AuthCourierVehicleFields(
                    vehicleTypeController: _vehicleTypeCtrl,
                    vehiclePlateController: _vehiclePlateCtrl,
                    fieldErrors: _fieldErrors,
                    loadingZones: _loadingZones,
                    zones: _zones,
                    selectedZoneId: _selectedZoneId,
                    onZoneChanged: (v) => setState(() => _selectedZoneId = v),
                  ),
                ],
                const SizedBox(height: 18),
                AuthPrimaryButton(
                  label: _mode == _AuthMode.login
                      ? (_isCourierRoleTab
                          ? 'Masuk sebagai Mitra Kurir'
                          : 'Masuk sebagai Pelanggan')
                      : (_mode == _AuthMode.registerCustomer
                          ? 'Buat Akun Pelanggan'
                          : 'Kirim Pendaftaran Kurir'),
                  submitting: _submitting,
                  useOrangeAccent:
                      _isCourierRoleTab && _mode == _AuthMode.login,
                  onPressed: _submit,
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildField({
    required TextEditingController controller,
    required String label,
    required String hint,
    required IconData icon,
    String? errorKey,
    bool obscureText = false,
    TextInputType? keyboardType,
    Widget? suffix,
    String? Function(String?)? validator,
  }) {
    final serverErr =
        errorKey != null ? _fieldErrors[errorKey]?.firstOrNull : null;
    return AuthFormField(
      controller: controller,
      label: label,
      hint: hint,
      icon: icon,
      errorText: serverErr,
      obscureText: obscureText,
      keyboardType: keyboardType,
      suffix: suffix,
      validator: validator,
    );
  }
}
