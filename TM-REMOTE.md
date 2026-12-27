# TM Remote for Windows

Open Preview.html in the parent folder to review the website offline. Keep Geometry.html beside it.

## Customer flow

Select TM-Charting or Market Geometry, arrange support and open TM Remote. Share the support ID with the verified specialist. Review the incoming request and accept or reject it. Keep the main window open during the session. End support and exit closes the main window and requests shutdown of all its connection windows. Minimizing leaves support available. Connect to a PC opens the original outgoing tools.

## Project files

- The local tm-support branch contains the Windows client and support-site. Edit the Dart and Rust sources here. The Windows workflow sets the app name and copies the blue TM Remote monitor icons from remot1.png. Its Python step checks that the support changes are present.
- The parent tm-patch.py is a standalone migration for the original fork at 9b640a1. The new branch already contains the changes. Do not apply the migration to later source revisions.
- support-site/config.php holds your WhatsApp numbers, websites and source link. The PHP page uses no customer database. It never receives the remote ID, password or session traffic. It opens WhatsApp with a draft containing only the selected product.
- The portal is also in Support/Support in the parent folder. Deploy one copy only. Use PHP 8 with HTTPS. No Python is needed on the web host.

## Before distribution

1. Review and publish the corresponding modified sources and licence with the release. Update the source links in the PHP config and Flutter app to the exact published revision. Keep RustDesk attribution. The existing network configuration is unchanged. This is not a private relay deployment.
2. Run Build TM Remote on your reviewed branch in GitHub Actions. Download the TM-Remote-Windows artifact, extract TM-Remote.exe and verify the publisher and build before distribution.
3. Test on two Windows PCs you control. Verify new requests require local approval, rejection blocks access, and closing via X, Alt+F4 or End support and exit disconnects a real session. Check Task Manager for remaining TM-Remote helpers, try reconnecting while closed and reboot to confirm no automatic launch. Test with an outgoing session open too.
4. Put the tested TM-Remote.exe beside index.php to enable the download button. Do not upload the Git repository, local tooling or preview files to the public web root.
