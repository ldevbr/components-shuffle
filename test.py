import os
import json
import re

# Função para extrair textos de um arquivo Blade
def extract_texts(content):
    # Captura os textos dentro das tags HTML
    texts = re.findall(r'>(.*?)<', content)
    return [text.strip() for text in texts if text.strip()]  # Retorna apenas textos não vazios

# Função para extrair imagens de um arquivo Blade (URLs em src de imagens)
def extract_images(content):
    # Captura os URLs das imagens dentro de tags <img>
    images = re.findall(r'<img[^>]+src="([^"]+)"', content)
    return list(set(images))  # Retorna URLs únicas de imagens

# Função para processar os arquivos Blade e armazenar as informações
def process_blade_files(components_directory):
    components_config = {}

    # Percorrer os diretórios e arquivos (agora incluindo subpastas)
    for root, dirs, files in os.walk(components_directory):
        for file in files:
            if file.endswith(".blade.php"):  # Filtra apenas arquivos Blade

                # Cria o nome do componente baseado no caminho relativo
                relative_path = os.path.relpath(root, components_directory)
                component_name = os.path.splitext(file)[0]  # Nome do componente (sem a extensão .blade.php)

                # Caminho completo do arquivo
                file_path = os.path.join(root, file)

                # Ler o conteúdo do arquivo Blade
                with open(file_path, 'r', encoding='utf-8') as f:
                    content = f.read()

                    # Extrair textos e imagens do conteúdo
                    texts = extract_texts(content)
                    images = extract_images(content)

                    # Organizar a configuração no formato hierárquico, considerando os diretórios
                    component_path = relative_path.replace(os.sep, "/")  # Substitui separadores de diretórios por "/"
                    if component_path not in components_config:
                        components_config[component_path] = {}

                    components_config[component_path][component_name] = {
                        "texts": texts,
                        "images": images,
                        "file_path": file_path  # Inclui o caminho completo do arquivo para referência
                    }

    return components_config

# Função para salvar a configuração em um arquivo JSON
def save_configuration(config, output_file):
    with open(output_file, 'w', encoding='utf-8') as f:
        json.dump(config, f, ensure_ascii=False, indent=4)

# Caminho para o diretório dos componentes
components_directory = './components'  # Ajuste para o caminho correto

# Processar os arquivos e gerar a configuração
components_config = process_blade_files(components_directory)

# Salvar a configuração em um arquivo JSON
save_configuration(components_config, './components_config.json')

print("Configuração gerada com sucesso!")