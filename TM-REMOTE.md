# TM Remote for Windows

The current support page is in `support-site`. The deployable website copy and ZIP are in the parent folder.

## Customer flow

Select TM-Charting or Market Geometry, arrange support and open TM Remote. Share the support ID with the verified specialist. Review the incoming request and accept or reject it. Keep the main window open during the session. End support and exit closes the main window and requests shutdown of all its connection windows. Minimizing leaves support available. Connect to a PC opens the original outgoing tools.

## Project files

- The local tm-support branch contains the Windows client and support-site. Edit the Dart and Rust sources here. The Windows workflow sets the app name and copies the blue TM Remote monitor icons from remot1.png. Its Python step checks that the support changes are present.
- The standalone migration for the original fork at 9b640a1 is in the sibling TM-Remote-Archive folder. The current branch already includes those changes.
- support-site/config.php holds your WhatsApp numbers, websites and source link. The PHP page uses no customer database. It never receives the remote ID, password or session traffic. It opens WhatsApp with a draft containing only the selected product.
- Deploy support-site on PHP 8 with HTTPS. The Quick Assist link opens the installed Windows app on supported systems. The page also provides the keyboard shortcut, Microsoft Store link, and Apple's Mac-to-Mac screen sharing guide.

## Build Windows setup locally

Run **Build TM Remote.bat** in this folder. It builds from the files on this PC and writes the portable app and setup to a new timestamped folder under `build`. It does not push or start a GitHub build.

Prepare Windows x64 with Python, Visual Studio C++ Build Tools, LLVM 15, NSIS, Rust 1.75 and Flutter 3.24.5. Use the Windows x64 Flutter engine and SDK patch pinned in `.github/workflows/tm-remote.yml`. Set `VCPKG_ROOT` to the vcpkg checkout pinned there. The launcher installs the required vcpkg dependencies and reuses its build cache.

Keep the checked-out `libs/hbb_common` submodule and restore the matching `bridge-artifact` generated files at their repository-relative paths. The project keeps those bridge files out of source control. Reuse them for compatible source edits. The launcher reports missing files before starting.

Set `TM_REMOTE_ID_SERVER` and `TM_REMOTE_PUBLIC_KEY` to your own RustDesk server address and public key. Set `TM_REMOTE_RELAY_SERVER` only if the relay differs from what the ID server advertises. A server on your own network can be used for local testing. For customer use, the server must be reachable from the customer’s network.

## Before distribution

On GitHub, select the `tm-support` branch in **Build TM Remote**. For a public-service test, enable **public_test** and leave the private server fields empty. The operator can sign in through RustDesk. For customer deployment, use the configured private server build.

1. Review and publish the corresponding modified sources and licence with the release. Update the source links in the PHP config and Flutter app to the exact published revision. Keep RustDesk attribution. Use a self-hosted RustDesk ID and relay server. Enter the ID hostname and public key from id_ed25519.pub when launching the Windows workflow. Enter a relay endpoint only if the ID server does not advertise the intended relay.
2. Build locally or run Build TM Remote on your reviewed branch in GitHub Actions. Both routes produce the portable TM-Remote.exe and the per-user TM-Remote-Setup.exe. Verify the publisher and build before distribution.
3. Test on two Windows PCs you control. Verify new requests require local approval, rejection blocks access, and closing via X, Alt+F4 or End support and exit disconnects a real session. Check Task Manager for remaining TM-Remote helpers, try reconnecting while closed and reboot to confirm no automatic launch. Test with an outgoing session open too.
4. Verify that Windows setup adds the Start menu shortcut and uninstall entry, then launches the installed app when Open TM Remote is selected. Test clipboard and file transfer in an approved session.
5. Put the tested TM-Remote-Setup.exe beside index.php to enable the download button. Upload the website files and the reviewed setup to the public web root.
