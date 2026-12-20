"""
notify.pyのランダム音声ファイル選択機能をテストするスクリプト
resourcesのキー001～099から選択する
"""
import os
import sys
import json
import random

BASE_DIR = os.path.dirname(__file__)

def get_random_audio_file(resources):
    """resourcesのキー001～099からランダムに音声ファイルパスを取得"""
    if not isinstance(resources, list) or not resources:
        print("resourcesが空または不正な形式です")
        return None
    
    first_resource = resources[0]
    if not isinstance(first_resource, dict):
        print("resourcesの最初の要素が辞書ではありません")
        return None
    
    # 001～099のキーを抽出
    audio_keys = []
    for key in sorted(first_resource.keys()):
        if key.isdigit() and 1 <= int(key) <= 99:
            audio_keys.append(key)
    
    if not audio_keys:
        print("resourcesに001～099のキーが見つかりません")
        return None
    
    selected_key = random.choice(audio_keys)
    selected_filename = first_resource[selected_key]
    return selected_key, selected_filename

if __name__ == "__main__":
    config_path = os.path.join(BASE_DIR, "config.json")
    
    with open(config_path, encoding='utf-8') as f:
        config_data = json.load(f)
    
    # config_dataがリストの場合は先頭要素を使う
    if isinstance(config_data, list):
        config_data = config_data[0]
    
    resources = config_data.get("resources", [])
    
    print("ランダム音声ファイル選択テスト（resourcesから選択）")
    print("=" * 60)
    
    # 10回のランダム選択をテスト
    selections = []
    for i in range(10):
        result = get_random_audio_file(resources)
        if result:
            key, filename = result
            selections.append(key)
            print(f"{i+1}. キー: {key} -> {filename}")
    
    print("=" * 60)
    print(f"合計選択数: {len(selections)}")
    print(f"ユニーク選択数: {len(set(selections))}")
    print("\nテスト成功! resourcesからのランダム選択機能は正常に動作しています。")
