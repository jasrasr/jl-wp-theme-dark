#!/usr/bin/env bash
set -euo pipefail

version() {
  git show "$1:style.css" | sed -n 's/^ *\* Version: *\([^ ]*\).*$/\1/p'
}

payload() {
  git archive --format=tar "$1" | python3 -c '
import hashlib, json, sys, tarfile
with tarfile.open(fileobj=sys.stdin.buffer, mode="r|") as archive:
    items = []
    for item in archive:
        if item.isdir():
            continue
        digest = hashlib.sha256(archive.extractfile(item).read()).hexdigest() if item.isfile() else ""
        items.append((item.name, item.type.decode("ascii"), item.mode, item.linkname, digest))
print(json.dumps(sorted(items)))
'
}

valid() {
  [[ "$1" =~ ^(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)$ ]]
}

higher() {
  [[ "$1" != "$2" && "$(printf '%s\n%s\n' "$1" "$2" | sort -V | tail -n 1)" == "$1" ]]
}

fail() {
  echo "::error file=style.css::$1"
  exit 1
}

check_increase() {
  higher "$1" "$2" || fail "Bump the Version in style.css above $2 before releasing changed theme files (found $1)."
}

latest_tag() {
  git tag --list 'v*' --sort=-version:refname | grep -E '^v(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)$' | sed -n '1p' || true
}

case "$1" in
  pr)
    base=$2
    candidate=$(version HEAD)
    previous=$(version "$base")
    valid "$candidate" || fail "Set a stable X.Y.Z Version in style.css."
    valid "$previous" || fail "The base branch must have a stable X.Y.Z Version in style.css."
    from_payload=$(payload "$base")
    to_payload=$(payload HEAD)
    if [[ "$from_payload" == "$to_payload" ]]; then
      echo "No install package changes (git archive honors export-ignore in .gitattributes)."
      exit 0
    fi
    check_increase "$candidate" "$previous"
    tag=$(latest_tag)
    if [[ -n "$tag" ]]; then check_increase "$candidate" "${tag#v}"; fi
    ;;
  compare)
    from_payload=$(payload "$2")
    to_payload=$(payload "$3")
    if [[ "$from_payload" == "$to_payload" ]]; then
      echo "same"
    else
      echo "different"
    fi
    ;;
  latest)
    latest_tag
    ;;
  *)
    echo "Usage: $0 pr BASE | compare FROM TO | latest" >&2
    exit 2
    ;;
esac
