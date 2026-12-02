import 'dart:async';
import 'dart:js_interop';
import 'dart:typed_data';
import 'package:web/web.dart' as web;
import 'image_picker_service.dart';

Future<PickedImageFile?> pickImageFromWeb() async {
  final completer = Completer<PickedImageFile?>();
  final input = web.HTMLInputElement()
    ..type = 'file'
    ..accept = 'image/png,image/jpeg,image/webp';

  void finish(PickedImageFile? value) {
    if (!completer.isCompleted) {
      completer.complete(value);
    }
  }

  input.onChange.listen((_) {
    final files = input.files;
    if (files == null || files.length == 0) {
      finish(null);
      return;
    }
    final file = files.item(0);
    if (file == null) {
      finish(null);
      return;
    }

    final reader = web.FileReader();
    reader.onLoadEnd.listen((_) {
      final result = reader.result;
      if (result == null) {
        finish(null);
        return;
      }
      final buffer = (result as JSArrayBuffer).toDart;
      final bytes = Uint8List.view(buffer);
      finish(
        PickedImageFile(
          bytes: bytes,
          fileName: file.name.isEmpty ? 'bukti_foto.jpg' : file.name,
          mimeType: file.type.isEmpty ? 'image/jpeg' : file.type,
        ),
      );
    });
    reader.readAsArrayBuffer(file);
  });

  input.click();
  return completer.future.timeout(
    const Duration(minutes: 2),
    onTimeout: () => null,
  );
}
