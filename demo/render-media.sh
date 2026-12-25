#!/usr/bin/env bash
#
# Renders media-src/*.html to media/ with headless Chrome, at twice the size.
#
# Usage: demo/render-media.sh [name ...]
#
# Without a name, renders every image. Set CHROME to the browser binary when it
# is not found, and QUALITY to change the JPEG quality (0 to 1).

set -euo pipefail

here="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
quality="${QUALITY:-0.95}"
chrome="${CHROME:-}"

if [ -z "$chrome" ]; then
	for candidate in "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" google-chrome google-chrome-stable chromium chromium-browser; do
		if command -v "$candidate" > /dev/null 2>&1; then
			chrome="$candidate"
			break
		fi
	done
fi
if [ -z "$chrome" ]; then
	echo "Chrome not found. Set CHROME to its path." >&2
	exit 1
fi

work="$(mktemp -d)"
trap 'rm -rf "$work"' EXIT

run_chrome() {
	"$chrome" --headless=new --disable-gpu --hide-scrollbars --no-first-run \
		--allow-file-access-from-files --user-data-dir="$work/profile" \
		--virtual-time-budget=3000 "$@" 2> /dev/null
}

if [ "$#" -eq 0 ]; then
	for source in "$here"/media-src/*.html; do
		set -- "$@" "$(basename "$source" .html)"
	done
fi

for name in "$@"; do
	source="$here/media-src/$name.html"
	if [ ! -f "$source" ]; then
		echo "No such image: $name" >&2
		exit 1
	fi

	if [ "$name" = "mark" ]; then
		run_chrome --force-device-scale-factor=2 --window-size=256,256 \
			--default-background-color=00000000 --screenshot="$work/mark.png" "file://$source"
		mv "$work/mark.png" "$here/media/mark.png"
		echo "media/mark.png"
		continue
	fi

	# Product pictures are square, and there are many of them, so they are packed tighter.
	size=800,500
	image_quality="$quality"
	case "$name" in
		shop-*)
			size=800,800
			image_quality="${QUALITY:-0.86}"
			;;
	esac

	run_chrome --force-device-scale-factor=2 --window-size="$size" \
		--screenshot="$work/shot.png" "file://$source"

	cat > "$work/encode.html" <<- HTML
		<img src="shot.png"><pre></pre><script>
		onload = () => {
			const image = document.querySelector( 'img' );
			const canvas = document.createElement( 'canvas' );
			canvas.width = image.naturalWidth;
			canvas.height = image.naturalHeight;
			canvas.getContext( '2d' ).drawImage( image, 0, 0 );
			document.querySelector( 'pre' ).textContent = canvas.toDataURL( 'image/jpeg', $image_quality );
		};
		</script>
	HTML
	run_chrome --dump-dom "file://$work/encode.html" \
		| sed -n 's/.*<pre>data:image\/jpeg;base64,\([^<]*\)<\/pre>.*/\1/p' \
		| base64 --decode > "$work/image.jpg"

	if [ ! -s "$work/image.jpg" ]; then
		echo "Could not render $name" >&2
		exit 1
	fi
	mv "$work/image.jpg" "$here/media/$name.jpg"
	rm "$work/shot.png"
	echo "media/$name.jpg"
done
