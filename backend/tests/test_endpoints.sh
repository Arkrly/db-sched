#!/usr/bin/env bash
set -euo pipefail

BASE_URL=${BASE_URL:-"http://localhost:8080"}

curl_json() {
  local method=$1
  local url=$2
  local data=${3:-""}

  if [[ -n "$data" ]]; then
    curl -s -X "$method" "$url" \
      -H 'Content-Type: application/json' \
      -d "$data"
  else
    curl -s -X "$method" "$url"
  fi
}

echo "==> Checking cluster health"
curl_json GET "$BASE_URL/api/metrics/cluster.php" | jq '.'

echo "==> Listing nodes"
curl_json GET "$BASE_URL/api/nodes/list.php" | jq '.'

echo "==> Submitting sample job"
curl_json POST "$BASE_URL/api/jobs/submit.php" '{"job_name":"Smoke Test","query_text":"SELECT 1","query_type":"SELECT","priority":5}' | jq '.'
