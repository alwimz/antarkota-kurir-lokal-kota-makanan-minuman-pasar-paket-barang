import 'dart:async';
import 'package:flutter/foundation.dart';
import 'package:flutter/services.dart';
import 'image_picker_web_stub.dart' if (dart.library.js_interop) 'image_picker_web_impl.dart' as web_picker;

class PickedImageFile {
  const PickedImageFile({
    required this.bytes,
    required this.fileName,
    required this.mimeType,
  });

  final Uint8List bytes;
  final String fileName;
  final String mimeType;
}

class ImagePickerService {
  ImagePickerService._();

  static const MethodChannel _channel =
      MethodChannel('id.antarkota.antarkota_app/image_picker');

  static Future<PickedImageFile?> pickImage() async {
    if (kIsWeb) {
      return web_picker.pickImageFromWeb();
    }

    final result = await _channel.invokeMapMethod<String, dynamic>('pickImage');
    if (result == null) return null;
    final rawBytes = result['bytes'];
    if (rawBytes is! Uint8List) return null;
    return PickedImageFile(
      bytes: rawBytes,
      fileName: result['name']?.toString() ?? 'bukti_foto.jpg',
      mimeType: result['mime']?.toString() ?? 'image/jpeg',
    );
  }
}
