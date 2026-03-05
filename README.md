# Product Name Generator API

This is a simple Laravel API that generates product names using the OpenAI API based on a product description and vibe words.

## Requirements

Make sure you have the following installed:

- PHP 8+
- Composer
- Laravel
- OpenAI API Key

## Installation

1. Clone the repository

```bash
git clone https://github.com/supremojvy25/ad-gen-api.git
cd ad-gen-api
```

2. Install dependencies

```bash
composer install
```

3. Copy the environment file

```bash
cp .env.example .env
```

4. Add your OpenAI API key to `.env`

```
OPENAI_API_KEY=your_openai_api_key_here
```

5. Generate application key

```bash
php artisan key:generate
```

## Running the Project

Start the Laravel development server:

```bash
php artisan serve
```

Server will run at:

```
http://127.0.0.1:8000
```

## API Endpoint

### Generate Product Names

**POST**

```
/api/generate-product-names
```

### Request Body

```json
{
  "product_description": "Portable smart speaker with deep bass",
  "vibe_words": "cool, modern, energetic"
}
```

### Example Response

```json
{
  "product_names": [
    "BassNova",
    "EchoPulse",
    "VibeBoom"
  ]
}
```

## Testing the API

You can test the API using:

- Postman
- Thunder Client (VS Code)
- Curl

Example curl request:

```bash
curl -X POST http://127.0.0.1:8000/api/generate-product-names \
-H "Content-Type: application/json" \
-d '{"product_description":"Portable speaker","vibe_words":"modern cool"}'
```

## Notes

- The API uses the OpenAI Chat Completion API.
- Make sure your OpenAI API key is valid.
- Do not commit your `.env` file to GitHub.
