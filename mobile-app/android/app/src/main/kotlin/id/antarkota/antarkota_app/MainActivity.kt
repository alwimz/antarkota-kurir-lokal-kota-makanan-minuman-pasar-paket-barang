package id.antarkota.antarkota_app

import android.app.Activity
import android.content.Context
import android.content.Intent
import android.net.Uri
import android.security.keystore.KeyGenParameterSpec
import android.security.keystore.KeyProperties
import android.util.Base64
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel
import java.io.ByteArrayOutputStream
import java.security.KeyStore
import javax.crypto.Cipher
import javax.crypto.KeyGenerator
import javax.crypto.SecretKey
import javax.crypto.spec.GCMParameterSpec

class MainActivity : FlutterActivity() {
    companion object {
        private const val SECURE_CHANNEL = "id.antarkota.antarkota_app/secure_storage"
        private const val IMAGE_CHANNEL = "id.antarkota.antarkota_app/image_picker"
        private const val KEY_ALIAS = "AntarKotaTokenKey"
        private const val PREF_NAME = "antarkota_secure_prefs"
        private const val PICK_IMAGE_REQUEST = 4091
    }

    private var pendingImageResult: MethodChannel.Result? = null

    override fun configureFlutterEngine(flutterEngine: FlutterEngine) {
        super.configureFlutterEngine(flutterEngine)

        MethodChannel(flutterEngine.dartExecutor.binaryMessenger, SECURE_CHANNEL).setMethodCallHandler { call, result ->
            val prefs = getSharedPreferences(PREF_NAME, Context.MODE_PRIVATE)
            when (call.method) {
                "write" -> {
                    val key = call.argument<String>("key")
                    val value = call.argument<String>("value")
                    if (key == null || value == null) {
                        result.error("INVALID_ARGS", "Missing key or value", null)
                        return@setMethodCallHandler
                    }
                    try {
                        val encrypted = encryptValue(value)
                        prefs.edit().putString(key, encrypted).apply()
                        result.success(true)
                    } catch (e: Exception) {
                        result.error("ENCRYPT_ERR", e.message, null)
                    }
                }
                "read" -> {
                    val key = call.argument<String>("key")
                    if (key == null) {
                        result.success(null)
                        return@setMethodCallHandler
                    }
                    val stored = prefs.getString(key, null)
                    if (stored == null) {
                        result.success(null)
                        return@setMethodCallHandler
                    }
                    try {
                        result.success(decryptValue(stored))
                    } catch (_: Exception) {
                        prefs.edit().remove(key).apply()
                        result.success(null)
                    }
                }
                "delete" -> {
                    val key = call.argument<String>("key")
                    if (key != null) {
                        prefs.edit().remove(key).apply()
                    }
                    result.success(true)
                }
                else -> result.notImplemented()
            }
        }

        MethodChannel(flutterEngine.dartExecutor.binaryMessenger, IMAGE_CHANNEL).setMethodCallHandler { call, result ->
            if (call.method == "pickImage") {
                if (pendingImageResult != null) {
                    result.error("BUSY", "Pemilihan gambar sedang berjalan.", null)
                    return@setMethodCallHandler
                }
                pendingImageResult = result
                val intent = Intent(Intent.ACTION_GET_CONTENT).apply {
                    type = "image/*"
                    addCategory(Intent.CATEGORY_OPENABLE)
                }
                startActivityForResult(Intent.createChooser(intent, "Pilih Foto Bukti"), PICK_IMAGE_REQUEST)
            } else {
                result.notImplemented()
            }
        }
    }

    @Deprecated("Deprecated in Java")
    override fun onActivityResult(requestCode: Int, resultCode: Int, data: Intent?) {
        super.onActivityResult(requestCode, resultCode, data)
        if (requestCode == PICK_IMAGE_REQUEST) {
            val res = pendingImageResult
            pendingImageResult = null
            if (res == null) return

            if (resultCode != Activity.RESULT_OK || data?.data == null) {
                res.success(null)
                return
            }

            val uri: Uri = data.data!!
            try {
                contentResolver.openInputStream(uri)?.use { stream ->
                    val buffer = ByteArrayOutputStream()
                    val chunk = ByteArray(8192)
                    var read: Int
                    while (stream.read(chunk).also { read = it } != -1) {
                        buffer.write(chunk, 0, read)
                        if (buffer.size() > 5 * 1024 * 1024) {
                            res.error("TOO_LARGE", "Ukuran gambar maksimal 5MB.", null)
                            return
                        }
                    }
                    val bytes = buffer.toByteArray()
                    val mime = contentResolver.getType(uri) ?: "image/jpeg"
                    res.success(mapOf("bytes" to bytes, "mime" to mime, "name" to "bukti_${System.currentTimeMillis()}.jpg"))
                } ?: res.success(null)
            } catch (e: Exception) {
                res.error("READ_ERR", e.message, null)
            }
        }
    }

    private fun getOrCreateKey(): SecretKey {
        val ks = KeyStore.getInstance("AndroidKeyStore").apply { load(null) }
        val existing = ks.getKey(KEY_ALIAS, null) as? SecretKey
        if (existing != null) return existing

        val generator = KeyGenerator.getInstance(KeyProperties.KEY_ALGORITHM_AES, "AndroidKeyStore")
        val spec = KeyGenParameterSpec.Builder(
            KEY_ALIAS,
            KeyProperties.PURPOSE_ENCRYPT or KeyProperties.PURPOSE_DECRYPT
        )
            .setBlockModes(KeyProperties.BLOCK_MODE_GCM)
            .setEncryptionPaddings(KeyProperties.ENCRYPTION_PADDING_NONE)
            .setKeySize(256)
            .build()
        generator.init(spec)
        return generator.generateKey()
    }

    private fun encryptValue(plain: String): String {
        val cipher = Cipher.getInstance("AES/GCM/NoPadding")
        cipher.init(Cipher.ENCRYPT_MODE, getOrCreateKey())
        val iv = cipher.iv
        val encrypted = cipher.doFinal(plain.toByteArray(Charsets.UTF_8))
        return Base64.encodeToString(iv, Base64.NO_WRAP) + ":" + Base64.encodeToString(encrypted, Base64.NO_WRAP)
    }

    private fun decryptValue(encoded: String): String {
        val parts = encoded.split(":")
        if (parts.size != 2) throw IllegalArgumentException("Invalid cipher format")
        val iv = Base64.decode(parts[0], Base64.NO_WRAP)
        val encrypted = Base64.decode(parts[1], Base64.NO_WRAP)
        val cipher = Cipher.getInstance("AES/GCM/NoPadding")
        cipher.init(Cipher.DECRYPT_MODE, getOrCreateKey(), GCMParameterSpec(128, iv))
        val plain = cipher.doFinal(encrypted)
        return String(plain, Charsets.UTF_8)
    }
}
