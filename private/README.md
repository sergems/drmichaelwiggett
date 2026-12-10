# Private info-pack asset

Place the approved Dr Michael Wiggett info-pack PDF at `private/dr-michael-wiggett-info-pack.pdf`, or set the `INFO_PACK_FILE` environment variable to another private absolute path. Do not place the PDF under `public/`; the download route verifies the email-bound token before streaming it.

Set `INFO_PACK_SECRET` in production to a long random value. The current development fallback is only for local preview.
