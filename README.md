[PIKKING_fixed.csv](https://github.com/user-attachments/files/28350746/PIKKING_fixed.csv)# 出荷進捗管理システム (Shipping Progress Manager)

上位システムから抽出されたピッキングリスト（CSV）を取り込み、現場での出荷進捗をリアルタイムに一元管理・可視化するためのシステムです。

## 💡 開発の背景 / 解決した課題
従来の現場管理における「データ取り込みの二重登録の手間」や「検索時の条件クリアによる視認性の低下」といった実務上のストレスを解消するため、現場目線に立った導線設計とUXの向上を意識して開発しました。

## ✨ 主な機能
- **上位システム抽出データ（CSV）のインポート**
  - 重複防止のための自動・手動データクリア機能
- **自動箱数計算ロジック**
  - 数量とSNP（出荷梱包数）に基づく正確な箱数の自動算出
- **検索条件連動型ダッシュボード**
  - 取引先や納入指示日で絞り込んだ際、その条件に完全連動する進捗サマリー（準備中/ピッキング中/出荷済）のリアルタイム集計
- **検索状態の維持（状態キープ）**
  - テーブル内でステータスを更新しても、かけている検索条件を失わずにシームレスに作業を継続できる導線設計

## ✨ 画面イメージ
- **出荷進捗管理システム　上位システムCSVファイル**

<img width="1895" height="936" alt="image" src="https://github.com/user-attachments/assets/476799ab-7cc1-4564-9b23-76c20614688f" />

例：上位システムの出荷指示ファイルCSV）
[PIKKING_fixed.zip](https://github.com/user-attachments/files/28350775/PIKKING_fixed.zip)

- **出荷進捗管理システム　上位システムCSVファイルインポート**
<img width="1684" height="881" alt="image" src="https://github.com/user-attachments/assets/9592c8b9-dde2-4430-8787-b3ac06523e9a" />

- **出荷進捗管理システム　一覧表示**

<img width="1856" height="903" alt="image" src="https://github.com/user-attachments/assets/fffd750f-5593-4606-be3a-365e6468f70c" />

  
## 🛠️ 使用技術
- **Backend:** PHP / Laravel
- **Database:** MySQL
- **Frontend:** Tailwind CSS / Bladeテンプレート
- **Environment:** Laravel Sail (Docker)
