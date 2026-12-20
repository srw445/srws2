# notify2.py

## 概要
config.jsonのscheduleで指定した曜日・時間に、resourcesの001～099の音声ファイルからランダムに1つを選んで再生するPythonアプリです。

## 機能
- config.jsonの設定に基づいて定期的に実行
- resourcesセクションのキー001～099からランダムに音声ファイルを選択
- 選択されたファイルを自動再生
- 再生結果をnotify.logへ記録
- Windowsでexe化してタスクスケジューラで常駐実行可能

## 設定方法
1. `config.json` のscheduleセクションで曜日と時刻を設定します：
```json
"schedule": [
  {
    "days": ["Everyday"],
    "time": "21:00"
  }
]
```
- `days`: 曜日（英語: Monday, Tuesday, ... Everyday で毎日）
- `time`: 時刻（24時間表記: HH:MM）

2. `config.json` のresourcesセクションに001～099のキーと音声ファイル名が設定されていることを確認します。

## 実行方法
1. notify.pyを実行
```
python notify.py
```

指定した曜日・時刻に自動的にランダム音声ファイルが再生されます。

## exe化（Windows）
1. pyinstallerをインストール
```
pip install pyinstaller
```
2. exeファイル作成
```
pyinstaller --onefile notify.py
```
3. distフォルダ内のnotify.exeをタスクスケジューラで常駐実行

## ログ
- 再生結果は `notify.log` に記録されます
- 選択されたキーとファイル名がログに記録されます

## テスト
ランダム音声ファイル選択機能のテスト:
```
python test_random_audio.py
```

## 注意
- config.jsonが存在しない場合はアプリが終了します
- resourcesセクションには001～099のキーが必須です
- exe化した場合、config.jsonとnotify.logはexeと同じフォルダに置いてください

## 動作環境
- Python 3.6.8以上
- Windows



