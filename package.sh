#!/bin/bash
set -eu
cd "$(dirname "$0")"
mkdir -p dist
cp LICENSE README.md CHANGELOG.md serendipity_event_plandalf/
trap 'rm serendipity_event_plandalf/{LICENSE,README.md,CHANGELOG.md}' EXIT
zip -q -X -r dist/serendipity_event_plandalf-1.0.0.zip serendipity_event_plandalf
