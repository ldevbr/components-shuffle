import os
import json
import re
from bs4 import BeautifulSoup

# Função para extrair textos de um arquivo Blade
def extract_texts(content):
    # Usando BeautifulSoup para extrair texto de forma recursiva e confiável
    soup = BeautifulSoup(content, 'html.parser')
    texts = [text.strip() for text in soup.stripped_strings if text.strip()]  # Extrai e limpa os textos
    return texts

# Função para extrair imagens de um arquivo Blade (URLs em src de imagens)
def extract_images(content):
    # Usando BeautifulSoup para capturar todas as imagens
    soup = BeautifulSoup(content, 'html.parser')
    images = [img['src'] for img in soup.find_all('img', src=True)]  # Captura as imagens
    return list(set(images))  # Retorna URLs únicas de imagens

# Função para extrair dados de listas (LI dentro de UL)
def extract_list_data(content):
    data = []
    # Usando BeautifulSoup para buscar todas as ULs
    soup = BeautifulSoup(content, 'html.parser')
    uls = soup.find_all('ul')  # Encontra todas as ULs no conteúdo

    for ul in uls:
        list_items = ul.find_all('li')  # Encontra todos os LIs dentro de cada UL
        if list_items:
            # Para cada LI, extraímos os textos recursivamente de todas as tags dentro de LI
            list_data = []
            for li in list_items:
                item_text = ' '.join(li.stripped_strings)  # Extrai o texto de dentro de LI, incluindo tags aninhadas
                list_data.append(item_text.strip())  # Adiciona o texto do LI à lista
            data.append({"texts": list_data})
    return data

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

                    # Extrair dados das listas (UL/LI)
                    list_data = extract_list_data(content)

                    # Organizar a configuração no formato hierárquico, considerando os diretórios
                    component_path = relative_path.replace(os.sep, "/")  # Substitui separadores de diretórios por "/"
                    if component_path not in components_config:
                        components_config[component_path] = {}

                    components_config[component_path][component_name] = {
                        "texts": texts,
                        "images": images,
                        "data": list_data,  # Adiciona o campo 'data' com os dados das listas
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
save_configuration(components_config, './components_config2.json')

print("Configuração gerada com sucesso!")
