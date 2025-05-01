package com.infotute.android;

import io.flutter.embedding.android.FlutterActivity;

/*public class MainActivity extends FlutterActivity {

}*/


/*
import io.flutter.embedding.engine.FlutterEngine;
import io.flutter.plugins.GeneratedPluginRegistrant;
import vn.hunghd.flutterdownloader.FlutterDownloaderPlugin;

public class MainActivity extends FlutterFragmentActivity {
    @Override
    public void configureFlutterEngine(FlutterEngine flutterEngine) {
        GeneratedPluginRegistrant.registerWith(flutterEngine);
        FlutterDownloaderPlugin.registerWith(flutterEngine);
    }
    // ...
}*/
import androidx.annotation.NonNull;
import io.flutter.embedding.android.FlutterActivity;
import io.flutter.embedding.engine.FlutterEngine;
import io.flutter.plugin.common.MethodCall;
import io.flutter.plugin.common.MethodChannel;

import javax.crypto.Cipher;
import javax.crypto.SecretKeyFactory;
import javax.crypto.spec.IvParameterSpec;
import javax.crypto.spec.PBEKeySpec;
import javax.crypto.spec.SecretKeySpec;
import java.util.HashMap;

public class MainActivity extends FlutterActivity {
    private final String CHANNEL = "flutter.dev/NDPSAESLibrary";

    private final int pswdIterations = 65536;
    private final int keySize = 256;
    private final byte[] ivBytes = {0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15};

    @Override
    public void configureFlutterEngine(@NonNull FlutterEngine flutterEngine) {
        super.configureFlutterEngine(flutterEngine);
        new MethodChannel(flutterEngine.getDartExecutor().getBinaryMessenger(), CHANNEL).setMethodCallHandler(
                (call, result) -> {
                    if (call.method.equals("NDPSAESInit")) {
                        HashMap<String, Object> hashMap = call.arguments();
                        String AESMethod = (String) hashMap.get("AES_Method");
                        String salt = (String) hashMap.get("encKey");
                        String encText = (String) hashMap.get("text");
                        String password = (String) hashMap.get("hashKey");
                        try {
                            if (AESMethod.equals("encrypt")) {
                                String encryption = getAtomEncryption(encText, salt,password);
                                result.success(encryption);
                            } else {
                                String decryption = getAtomDecryption(encText, salt,password);
                                result.success(decryption);
                            }
                        } catch (Exception e) {
                            result.error("Error", "AES logic failed", null);
                            e.printStackTrace();
                        }
                    } else {
                        result.notImplemented();
                    }
                }
        );
    }

    private String getAtomEncryption(String plainText, String salt,String password) throws Exception {
        byte[] saltBytes = salt.getBytes("UTF-8");
        SecretKeyFactory factory = SecretKeyFactory.getInstance("PBKDF2WithHmacSHA512");
        PBEKeySpec spec = new PBEKeySpec(password.toCharArray(), saltBytes, pswdIterations, keySize);
        SecretKeySpec secretKey = new SecretKeySpec(factory.generateSecret(spec).getEncoded(), "AES");
        IvParameterSpec localIvParameterSpec = new IvParameterSpec(ivBytes);
        Cipher cipher = Cipher.getInstance("AES/CBC/PKCS5Padding");
        cipher.init(Cipher.ENCRYPT_MODE, secretKey, localIvParameterSpec);
        byte[] encryptedTextBytes = cipher.doFinal(plainText.getBytes("UTF-8"));
        return byteToHex(encryptedTextBytes);
    }

    private String byteToHex(byte[] byData) {
        StringBuilder sb = new StringBuilder(byData.length * 2);
        for (byte b : byData) {
            int v = b & 0xFF;
            if (v < 16) {
                sb.append('0');
            }
            sb.append(Integer.toHexString(v));
        }
        return sb.toString().toUpperCase();
    }

    private String getAtomDecryption(String encryptedText, String salt,String password) throws Exception {
        byte[] saltBytes = salt.getBytes("UTF-8");
        byte[] encryptedTextBytes = hex2ByteArray(encryptedText);
        SecretKeyFactory factory = SecretKeyFactory.getInstance("PBKDF2WithHmacSHA512");
        PBEKeySpec spec = new PBEKeySpec(password.toCharArray(), saltBytes, pswdIterations, keySize);
        SecretKeySpec secretKey = new SecretKeySpec(factory.generateSecret(spec).getEncoded(), "AES");
        IvParameterSpec localIvParameterSpec = new IvParameterSpec(ivBytes);
        Cipher cipher = Cipher.getInstance("AES/CBC/PKCS5Padding");
        cipher.init(Cipher.DECRYPT_MODE, secretKey, localIvParameterSpec);
        byte[] decryptedTextBytes = cipher.doFinal(encryptedTextBytes);
        return new String(decryptedTextBytes);
    }

    private byte[] hex2ByteArray(String sHexData) {
        byte[] rawData = new byte[sHexData.length() / 2];
        for (int i = 0; i < rawData.length; i++) {
            int index = i * 2;
            int v = Integer.parseInt(sHexData.substring(index, index + 2).trim(), 16);
            rawData[i] = (byte) v;
        }
        return rawData;
    }
}