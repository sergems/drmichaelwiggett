# Private info-pack asset

Place the approved Dr Michael Wiggett info-pack PDF at `private/dr-michael-wiggett-info-pack.pdf`, or set the `INFO_PACK_FILE` environment variable to another private absolute path. Do not place the PDF under `public/`; the download route verifies the email-bound token before streaming it.

The deployment package includes a random secret in `private/.info-pack-secret`; keep this file outside the public document root. You may override it with `INFO_PACK_SECRET` in the hosting environment. The approved PDF and a working cPanel mail transport still need to be supplied/configured before enabling the lead-capture flow.
