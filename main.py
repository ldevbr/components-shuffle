from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.common.keys import Keys
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import inflect
from bs4 import BeautifulSoup
import time
import os
import requests
from urllib.parse import urlparse

target_url = "https://shuffle.dev/components/tailwind/"

themes = [
    "saturn",
    "flaro",
    "gradia",
    "solstice",
    "basko",
    "zanrly",
    "nightsable",
    "zeus",
    "artemis",
    "trizzle",
    "zospace",
    "wrexa",
    "flex",
    "uinel",
    "shopal",
    "yofte",
    "nigodo",
    "atis",
    "boldui",
    "acros",
    "pstls",
    "bendis",
    "metis",
    "shuffle-ux",
    "cronos",
    "suncealand",
    "vendia",
    "coleos",
    "consulty",
    "sirius",
    "casper",
    "mirga",
    "filytreck",
    "simple",
    "shopky",
    "dashy",
    "aurora",
    "flow",
    "vista",
    "asitrastudio",
    ]

def login(driver):

    login_url = "https://shuffle.dev/login"
    email = "luis.hscc@gmail.com"  
    password = "XceVUj9KXt3Kh@9"

    try:
        driver.get(login_url)
        time.sleep(3) 
        
        email_input = driver.find_element(By.ID, 'email')
        email_input.send_keys(email)

        password_input = driver.find_element(By.ID, 'password')
        password_input.send_keys(password)

        login_button = driver.find_element(By.XPATH, '//button[@stype="submit"]')
        login_button.click()
        time.sleep(5) 
    except Exception as e:
        print(f"Erro durante o login: {e}")

    # Função para baixar e salvar as imagens
def download_image(url, folder, filename):
    try:
        # Verifica e ajusta a URL, se necessário
        if not url.startswith("http"):
            url = f"https://shuffle.dev{url}"

        retries = 3
        for attempt in range(retries):
            try:
                img_data = requests.get(url, timeout=10).content
                with open(os.path.join(folder, filename), 'wb') as f:
                    f.write(img_data)
                print(f"Imagem salva: {filename}")
                return
            except Exception as e:
                print(f"Tentativa {attempt + 1} falhou para {url}: {e}")
                time.sleep(2)  # Espera antes de tentar novamente
        print(f"Erro: Não foi possível baixar a imagem {url} após {retries} tentativas")
    except Exception as e:
        print(f"Erro ao processar a imagem {url}: {e}")

def get_code(driver, theme, category):
    p = inflect.engine()
    output_folder = f"components/{theme}/{category}"
    assets_folder = f"assets/{theme}/{category}"

    html = driver.page_source
    soup = BeautifulSoup(html, 'html.parser')

    # code_divs = soup.find_all(class_='language-html')
    # codes = [div.get_text().strip() for div in code_divs if div.get_text().strip()]

    images = soup.find_all('img', class_='component-preview')

    # if not os.path.exists(output_folder):
        # os.makedirs(output_folder)

    if not os.path.exists(assets_folder):
        os.makedirs(assets_folder)

    # Faz o download de todas as imagens
    for i, img in enumerate(images):
        img_url = img.get('src', '')  # Garante que a URL exista
        if img_url:
            img_filename = f"{category}_{p.number_to_words(i + 1)}.webp"
            download_image(img_url, assets_folder, img_filename)
        else:
            print(f"Imagem {i + 1} não possui URL válida")

    print(f"Processo concluído para categoria: {category}")
    # for i, code in enumerate(codes):
        # output_file = os.path.join(output_folder, f"{category}_{p.number_to_words(i + 1)}.blade.php")
        # with open(output_file, 'w') as file:
            # file.write(code) 

def extract_links(driver):
    links_array = []  
    
    try:
        categories_list = driver.find_element(By.XPATH, '/html/body/div[6]/div/div[1]/div[3]/ul')
        items = categories_list.find_elements(By.TAG_NAME, 'li')

        for item in items:
            link_element = item.find_element(By.TAG_NAME, 'a')
            href = link_element.get_attribute('href')
            
            title_element = item.find_element(By.XPATH, './/span[@class="text-secondary text-sm font-semibold"]')
            title = title_element.text.strip() if title_element else ""

            if href:
                links_array.append({
                    'link': href,
                    'title': title,
                })

    except Exception as e:
        print(f"Erro ao extrair os links: {e}")

    return links_array  

def extract_navigation_links(driver):
    links_array = [] 
    
    try:
        pagination_list = WebDriverWait(driver, 10).until(
            EC.visibility_of_element_located((By.XPATH, '/html/body/div[6]/div/div[2]/div[2]/ul'))
        )

        items = pagination_list.find_elements(By.TAG_NAME, 'li')

        first_page_link = None
        last_page_link = None
        page_numbers = []

        for item in items:
            link_elements = item.find_elements(By.TAG_NAME, 'a')
            if link_elements:
                for link_element in link_elements:
                    href = link_element.get_attribute('href')
                    if href:
                        page_number = href.split('=')[-1]  
                        if page_number.isdigit(): 
                            page_numbers.append(int(page_number))
                        elif '...' in item.text:  
                            last_page_link = href  
                        elif 'Previous' in link_element.get_attribute('title'):  
                            first_page_link = href 

        if page_numbers:
            min_page = min(page_numbers)  
            max_page = max(page_numbers)  

            for page in range(min_page, max_page + 1):
                links_array.append(f'?page={page}')
            
            if last_page_link and max_page != int(last_page_link.split('=')[-1]):
                links_array.append(last_page_link)

            if first_page_link:
                links_array.insert(0, first_page_link)

    except Exception as e:
        print(f"Erro ao extrair os links de navegação: {e}")

    return links_array  

def extract_last_word(url):
    path = urlparse(url).path
    path_parts = path.split('/')
    return path_parts[-1]

def scrape(driver):
    try:
        for theme in themes:
            target_url = f"https://shuffle.dev/components/tailwind/{theme}/"
            driver.get(target_url)
            time.sleep(5)  

            categories = extract_links(driver)

            for category in categories:
                
                category_url = category['link']
                category_name = extract_last_word(category_url)
                driver.get(category_url)
                time.sleep(5)  

                navigations = extract_navigation_links(driver)

                for navigation in navigations:
                    navigation_link = category_url + navigation
                    driver.get(navigation_link)
                    time.sleep(5)  

                    get_code(driver, theme, category_name)

    except Exception as e:
        print(f"Erro durante o processo de scraping: {e}")

def handle():

    chrome_options = Options()
    # chrome_options.add_argument("--headless")  # Ativa o modo headless


    driver = webdriver.Chrome(options=chrome_options)

    try:
        login(driver)
        scrape(driver)
    except Exception as e:
        print(f"Erro durante o processo: {e}")

    finally:
        driver.quit()

handle()