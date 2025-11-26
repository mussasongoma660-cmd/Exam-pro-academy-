#!/data/data/com.termux/files/usr/bin/bash

DB_PATH=~/exam_portal/server/exampro.db

function ongeza_mtihani() {
  read -p "Jina la mtihani: " jina
  read -p "Link ya mtihani (Google Drive au URL): " link
  sqlite3 "$DB_PATH" "INSERT INTO exams (name, link) VALUES ('$jina', '$link');"
  echo "Mtihani umeongezwa."
}

function tengeneza_token() {
  read -p "Chagua exam ID: " exam_id
  read -p "Ingiza tokeni mpya: " token
  sqlite3 "$DB_PATH" "INSERT INTO tokens (token, exam_id) VALUES ('$token', $exam_id);"
  echo "Tokeni imeongezwa."
}

function onyesha_mitihani() {
  echo "Mitihani iliyopo:"
  sqlite3 "$DB_PATH" "SELECT id, name FROM exams;"
}

function onyesha_tokeni() {
  echo "Tokeni zilizopo:"
  sqlite3 "$DB_PATH" "SELECT id, token, exam_id, used FROM tokens;"
}

while true; do
  echo ""
  echo "=== Exam Pro Academy Admin ==="
  echo "1. Ongeza Mtihani"
  echo "2. Tengeneza Token"
  echo "3. Orodhesha Mitihani"
  echo "4. Orodhesha Tokeni"
  echo "5. Toka"
  read -p "Chagua chaguo (1-5): " chaguo

  case $chaguo in
    1) ongeza_mtihani ;;
    2) tengeneza_token ;;
    3) onyesha_mitihani ;;
    4) onyesha_tokeni ;;
    5) echo "Bye!"; exit 0 ;;
    *) echo "Chaguo si sahihi." ;;
  esac
done
