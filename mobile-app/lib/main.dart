import 'package:flutter/material.dart';
import 'app.dart';
import 'core/app_config.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  AppConfig.ensureInitialized();
  runApp(const AntarKotaApp());
}
