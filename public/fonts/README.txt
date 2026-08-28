Answer fonts bundled with the Fatwa Management System
=====================================================

ScheherazadeNew-Regular.woff2 — Arabic answer text, default (family: "Scheherazade New", 400)
ScheherazadeNew-Bold.woff2    — Arabic bold                (family: "Scheherazade New", 700)
JameelNooriNastaleeq.woff2    — Urdu answer text           (family: "Jameel Noori Nastaleeq")

These load automatically on fatwa pages via @font-face (see
FMS\FMS_Defaults::font_face_css). Browsers only download a font when text on the
page actually uses it, so the larger Urdu Nastaliq file is fetched only on pages
that contain Urdu.

Scheherazade New is SIL Open Font Licensed — see ScheherazadeNew-OFL.txt (bundled
per the license). It is freely embeddable. Jameel Noori Nastaleeq is licensed
separately (your responsibility).
