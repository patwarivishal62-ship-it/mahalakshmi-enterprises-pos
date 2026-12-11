#!/usr/bin/env bash
# Called by .github/workflows/build-windows.yml after a successful build:
# attaches the installer + portable zip to the "windows-installer" release
# (kept out of the workflow file so it can be maintained with normal pushes).
set -euo pipefail

TAG="windows-installer"
shopt -s nullglob
FILES=(packaging/build/dist/*.exe packaging/build/dist/*.zip)
if [ ${#FILES[@]} -eq 0 ]; then
  echo "No dist files found under packaging/build/dist/" >&2
  exit 1
fi

if gh release view "$TAG" >/dev/null 2>&1; then
  gh release upload "$TAG" "${FILES[@]}" --clobber
else
  gh release create "$TAG" "${FILES[@]}" \
    --title "Mahalakshmi POS - Windows installer" \
    --prerelease \
    --notes "Built automatically from commit ${GITHUB_SHA::7}. Install: double-click the Setup.exe, then the Mahalakshmi POS icon opens the software. See packaging/INSTALL_GUIDE.md."
fi
echo "Release ready: tag $TAG"
