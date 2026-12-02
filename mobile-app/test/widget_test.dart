import 'dart:convert';
import 'package:antarkota_app/app.dart';
import 'package:antarkota_app/core/api_client.dart';
import 'package:antarkota_app/core/app_config.dart';
import 'package:antarkota_app/core/app_dependencies.dart';
import 'package:antarkota_app/core/app_theme.dart';
import 'package:antarkota_app/core/secure_token_storage.dart';
import 'package:antarkota_app/domain/models/order_models.dart';
import 'package:antarkota_app/domain/models/wallet_models.dart';
import 'package:antarkota_app/presentation/screens/auth/auth_screen.dart';
import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:http/http.dart' as http;
import 'package:http/testing.dart';
import 'package:shared_preferences/shared_preferences.dart';

void main() {
  setUp(() {
    SharedPreferences.setMockInitialValues({});
  });

  tearDown(() {
    AppConfig.setBaseUrlOverride(null);
  });

  test('AppConfig validates local HTTP vs public HTTPS and resolves media URLs', () {
    AppConfig.setBaseUrlOverride('http://192.168.1.10:8080/');
    expect(AppConfig.apiBaseUrl, 'http://192.168.1.10:8080');
    expect(
      AppConfig.resolveMediaUrl('http://127.0.0.1:8000/storage/proofs/a.jpg'),
      'http://192.168.1.10:8080/storage/proofs/a.jpg',
    );

    AppConfig.setBaseUrlOverride('http://api.example.com');
    expect(() => AppConfig.apiBaseUrl, throwsStateError);

    expect(
      AppConfig.extractApiBaseUrlFromUri(
        Uri.parse('http://127.0.0.1:18910/?api_base_url=http%3A%2F%2F127.0.0.1%3A18911'),
      ),
      'http://127.0.0.1:18911',
    );
    expect(
      AppConfig.extractApiBaseUrlFromUri(
        Uri.parse('http://127.0.0.1:18910/#/?api_base_url=http%3A%2F%2F127.0.0.1%3A8000'),
      ),
      'http://127.0.0.1:8000',
    );
    expect(
      AppConfig.extractApiBaseUrlFromUri(Uri.parse('http://127.0.0.1:18910/#/')),
      isNull,
    );
  });

  test('AppFormat.rupiah and model parsing handle all 5 services and wallet', () {
    expect(AppFormat.rupiah(15000), 'Rp 15.000');
    expect(AppFormat.rupiah(-2500), '-Rp 2.500');

    final quote = OrderQuoteModel.fromJson({
      'service_type': 'pasar',
      'service_label': 'Pasar',
      'origin_zone_id': 1,
      'origin_zone_name': 'Kecamatan Klojen',
      'destination_zone_id': 5,
      'destination_zone_name': 'Kecamatan Kedungkandang',
      'distance_km': 4.8,
      'eta_minutes': 29,
      'base_fare_idr': 6000,
      'distance_fare_idr': 12000,
      'weight_surcharge_idr': 0,
      'jastip_fee_idr': 3000,
      'subtotal_delivery_idr': 21000,
      'discount_idr': 6300,
      'delivery_fee_total_idr': 14700,
      'estimated_item_cost_idr': 85000,
      'grand_total_idr': 99700,
      'promo_valid': true,
      'promo_code': 'HEMATKOTA30',
      'promo_message': 'Promo HEMATKOTA30 berhasil diterapkan!',
    });

    expect(quote.grandTotalIdr, 99700);
    expect(quote.promoValid, isTrue);

    final wallet = CourierWalletSummaryModel.fromJson({
      'deposit_balance_idr': 150000,
      'min_courier_deposit_idr': 20000,
      'pending_cod_idr': 42000,
      'today_earning_idr': 18500,
      'transactions': [
        {
          'id': 1,
          'type': 'topup',
          'amount_idr': 190000,
          'balance_before_idr': 0,
          'balance_after_idr': 190000,
          'description': 'Deposit awal',
        },
      ],
      'topups': [],
      'withdraws': [],
    });

    expect(wallet.isBelowMinDeposit, isFalse);
    expect(wallet.transactions.length, 1);
  });

  test('ApiClient handles 422 validation and 401 unauthorized auto-logout', () async {
    await SecureTokenStorage.saveToken('test-bearer-token');
    var unauthorizedTriggered = false;

    final mockClient = MockClient((req) async {
      if (req.url.path == '/api/v1/orders/quote') {
        return http.Response(
          jsonEncode({
            'success': false,
            'message': 'Zona tidak valid.',
            'errors': {
              'origin_zone_id': ['Zona asal wajib dipilih.'],
            },
          }),
          422,
        );
      }
      if (req.url.path == '/api/v1/auth/me') {
        return http.Response(jsonEncode({'message': 'Unauthenticated.'}), 401);
      }
      return http.Response('{}', 200);
    });

    AppConfig.setBaseUrlOverride('http://127.0.0.1:8000');
    final api = ApiClient(
      client: mockClient,
      onUnauthorized: () => unauthorizedTriggered = true,
    );

    await expectLater(
      api.postJson('/api/v1/orders/quote', body: {}),
      throwsA(
        isA<ApiException>()
            .having((e) => e.statusCode, 'statusCode', 422)
            .having(
              (e) => e.firstFieldError('origin_zone_id'),
              'fieldError',
              'Zona asal wajib dipilih.',
            ),
      ),
    );

    await expectLater(
      api.getJson('/api/v1/auth/me'),
      throwsA(isA<ApiException>().having((e) => e.statusCode, 'statusCode', 401)),
    );
    expect(unauthorizedTriggered, isTrue);
    expect(await SecureTokenStorage.readToken(), isNull);
  });

  testWidgets('Onboarding transitions cleanly to AuthScreen', (tester) async {
    final mockClient = MockClient((req) async {
      if (req.url.path == '/api/v1/zones') {
        return http.Response(
          jsonEncode({
            'success': true,
            'data': [
              {
                'id': 1,
                'code': 'MLG-KJN',
                'name': 'Kecamatan Klojen',
                'latitude': -7.9778,
                'longitude': 112.6305,
              }
            ],
          }),
          200,
        );
      }
      return http.Response(jsonEncode({'success': true, 'data': []}), 200);
    });

    AppConfig.setBaseUrlOverride('http://127.0.0.1:8000');
    final deps = AppDependencies(apiClient: ApiClient(client: mockClient));

    tester.view.physicalSize = const Size(390, 844);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);
    addTearDown(tester.view.resetDevicePixelRatio);

    await tester.pumpWidget(
      AntarKotaApp(dependencies: deps, skipBootstrap: true),
    );
    await tester.pumpAndSettle();

    expect(
      find.text('Kirim & Titip Beli Dalam Kota Lebih Cepat'),
      findsOneWidget,
    );
    expect(tester.takeException(), isNull);

    // Advance slides in portrait and verify landscape layout without overflow
    await tester.tap(find.text('Lanjutkan'));
    await tester.pumpAndSettle();
    expect(
      find.text('Titip Belanja Pakai Talangan Mitra Kurir'),
      findsOneWidget,
    );
    expect(tester.takeException(), isNull);

    tester.view.physicalSize = const Size(844, 390);
    await tester.pumpAndSettle();
    expect(
      find.text('Titip Belanja Pakai Talangan Mitra Kurir'),
      findsOneWidget,
    );
    expect(tester.takeException(), isNull);

    await tester.tap(find.text('Lewati ke Masuk'));
    await tester.pumpAndSettle();

    expect(find.text('Masuk ke AntarKota'), findsOneWidget);
    expect(find.text('Pelanggan'), findsOneWidget);
    expect(find.text('Mitra Kurir'), findsOneWidget);

    await tester.tap(find.text('Masuk sebagai Pelanggan'));
    await tester.pump();
    expect(find.text('Email atau No. HP wajib diisi'), findsOneWidget);
  });

  testWidgets(
      'AuthScreen renders cleanly without overflow in portrait and landscape',
      (tester) async {
    final mockClient = MockClient((req) async {
      if (req.url.path == '/api/v1/zones') {
        return http.Response(
          jsonEncode({
            'success': true,
            'data': [
              {
                'id': 1,
                'code': 'MLG-KJN',
                'name': 'Kecamatan Klojen',
                'latitude': -7.9778,
                'longitude': 112.6305,
              }
            ],
          }),
          200,
        );
      }
      return http.Response(jsonEncode({'success': true, 'data': []}), 200);
    });

    AppConfig.setBaseUrlOverride('http://127.0.0.1:8000');
    final deps = AppDependencies(apiClient: ApiClient(client: mockClient));

    // Portrait 390x844
    tester.view.physicalSize = const Size(390, 844);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);
    addTearDown(tester.view.resetDevicePixelRatio);

    await tester.pumpWidget(
      MaterialApp(
        theme: AppTheme.lightTheme,
        home: AuthScreen(
          deps: deps,
          onAuthenticated: (_) {},
        ),
      ),
    );
    await tester.pump(const Duration(milliseconds: 300));

    expect(find.text('Masuk ke AntarKota'), findsOneWidget);
    expect(find.text('Lacak Live'), findsOneWidget);
    expect(find.text('Daftar Pelanggan'), findsOneWidget);
    expect(find.text('Daftar Kurir'), findsOneWidget);
    expect(tester.takeException(), isNull);

    // Switch to Register Courier
    await tester.ensureVisible(find.text('Daftar Kurir'));
    await tester.tap(find.text('Daftar Kurir'));
    await tester.pump(const Duration(milliseconds: 300));
    expect(find.text('Daftar Mitra Kurir'), findsOneWidget);
    expect(find.text('Kirim Pendaftaran Kurir'), findsOneWidget);
    expect(tester.takeException(), isNull);

    // Landscape 844x390
    tester.view.physicalSize = const Size(844, 390);
    await tester.pump(const Duration(milliseconds: 300));
    expect(find.text('Daftar Mitra Kurir'), findsOneWidget);
    expect(tester.takeException(), isNull);

    // Back to Login in landscape
    await tester.ensureVisible(find.text('Sudah punya akun? Kembali ke Masuk'));
    await tester.tap(find.text('Sudah punya akun? Kembali ke Masuk'));
    await tester.pump(const Duration(milliseconds: 300));
    expect(find.text('Masuk ke AntarKota'), findsOneWidget);
    expect(tester.takeException(), isNull);
  });
}
