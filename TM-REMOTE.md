# TM Remote for Windows

Open Preview.html in the parent folder to review the website offline. Keep Geometry.html beside it.

## Customer flow

Select TM-Charting or Market Geometry, arrange support and open TM Remote. Share the support ID with the verified specialist. Review the incoming request and accept or reject it. Keep the main window open during the session. End support and exit closes the main window and requests shutdown of all its connection windows. Minimizing leaves support available. Connect to a PC opens the original outgoing tools.

## Project files

- The local tm-support branch contains the Windows client and support-site. Edit the Dart and Rust sources here. The Windows workflow sets the app name and copies the blue TM Remote monitor icons from remot1.png. Its Python step checks that the support changes are present.
- The parent tm-patch.py is a standalone migration for the original fork at 9b640a1. The new branch already contains the changes. Do not apply the migration to later source revisions.
- support-site/config.php holds your WhatsApp numbers, websites and source link. The PHP page uses no customer database. It never receives the remote ID, password or session traffic. It opens WhatsApp with a draft containing only the selected product.
- Deploy support-site on PHP 8 with HTTPS. The Quick Assist link opens the installed Windows app on supported systems. The page also provides the keyboard shortcut, Microsoft Store link, and Apple's Mac-to-Mac screen sharing guide.

## Before distribution

1. Review and publish the corresponding modified sources and licence with the release. Update the source links in the PHP config and Flutter app to the exact published revision. Keep RustDesk attribution. Use a self-hosted RustDesk ID and relay server. Enter the ID hostname and public key from id_ed25519.pub when launching the Windows workflow. Enter a relay endpoint only if the ID server does not advertise the intended relay.
2. Run Build TM Remote on your reviewed branch in GitHub Actions. The TM-Remote-Windows artifact contains the portable TM-Remote.exe and the per-user TM-Remote-Setup.exe. Verify the publisher and build before distribution.
3. Test on two Windows PCs you control. Verify new requests require local approval, rejection blocks access, and closing via X, Alt+F4 or End support and exit disconnects a real session. Check Task Manager for remaining TM-Remote helpers, try reconnecting while closed and reboot to confirm no automatic launch. Test with an outgoing session open too.
4. Verify that Windows setup adds the Start menu shortcut and uninstall entry, then launches the installed app when Open TM Remote is selected. Test clipboard and file transfer in an approved session.
5. Put the tested TM-Remote-Setup.exe beside index.php to enable the download button. Upload the website files and the reviewed setup to the public web root.
