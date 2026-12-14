#!/usr/bin/env bash
set -e

cd "$(dirname "$0")/.."

THEME_SLUG="dw-theme"
BUILD_DIR="./build"
ZIP_NAME="${THEME_SLUG}.zip"

# Stage inside a slug-named subdirectory so the archive unpacks to a top-level
# dw-theme/ folder, which is what WordPress expects when installing or
# replacing a theme from a zip.
STAGE_DIR="$BUILD_DIR/$THEME_SLUG"

rm -rf "$BUILD_DIR" "$ZIP_NAME"
mkdir -p "$STAGE_DIR"

# Only runtime theme files. CI config, build scripts and release metadata stay
# out of the distribution.
for path in style.css theme.json functions.php README.md screenshot.png inc templates parts patterns assets styles; do
	if [ -e "$path" ]; then
		cp -R "$path" "$STAGE_DIR/"
	fi
done

find "$STAGE_DIR" -name '.DS_Store' -delete

# WordPress won't recognise a theme without these, so fail before uploading a
# broken zip.
for required in style.css theme.json templates/index.html; do
	if [ ! -e "$STAGE_DIR/$required" ]; then
		echo "[ERROR] $required is missing from the build"
		exit 1
	fi
done

cd "$BUILD_DIR"
zip -q -r "../$ZIP_NAME" "$THEME_SLUG"
cd ..

rm -rf "$BUILD_DIR"

if [ ! -s "$ZIP_NAME" ]; then
	echo "[ERROR] $ZIP_NAME was not created"
	exit 1
fi

echo "Build complete: $ZIP_NAME"
unzip -l "$ZIP_NAME"
