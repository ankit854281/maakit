# WAR BORN Android test edition
The single source of gameplay is ../warborn/index.html. The Android WebView wrapper packages it locally, does not request internet access, and enforces landscape. Existing web save data is separate from Android app storage. The debug APK is not a Play Store production release and may require uninstalling an older debug build if its signing key differs. Uninstalling deletes local progress.
Build: copy the four files in ../warborn into app/src/main/assets/www, then run Gradle 8.9 with JDK 17 and Android SDK 34: gradle assembleDebug.
GitHub Actions runs the browser smoke suite and produces a test APK on success. Online multiplayer, true 3D and production signing are not implemented in this edition.
