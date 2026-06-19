# How to Run the Project

This project is built using Vue 3 for the frontend and Laravel for the backend. To run this project, you will need to have the following installed on your system:

- Composer
- Node.js
- MySQL

## Steps to Run the Project

### 1. Clone the Repository

First, clone the repository to your local machine.

### 2. Install Frontend Dependencies

Navigate into the frontend directory and install the necessary dependencies:

```bash
cd frontend
npm install
npm run dev
```

### 3. Install Backend Dependencies

Navigate into the backend directory and install the necessary dependencies:

```bash
cd backend
composer install
```

### 4. Configure Environment

Create a `.env` file by copying the contents of `.env.example`:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Run migrations and seed the database:

```bash
php artisan migrate --seed
```

### 5. Serve the Application

Run the following command to start the Laravel development server:

```bash
php artisan serve
```

Now, your project should be up and running!


##  WhatsApp Bot (Node.js) — Overview

This project includes a WhatsApp Bot built with **Node.js + Express**.  
The bot acts as the **middle layer** between:

1. **Meta WhatsApp Cloud API** (incoming & outgoing WhatsApp messages)
2. **Laravel Backend API** (user data, authentication, business logic)
⚠️ Note: If running locally, WhatsApp can’t reach your machine directly you’ll need Ngrok to expose your bot to the internet.
### How it Works

- Meta sends incoming WhatsApp messages → **Bot receives them via webhook**
- Bot forwards message data to the **Laravel API**
- Laravel responds with instructions (save user, return message, etc.)
- Bot sends the response back to **WhatsApp Cloud API**

The bot can run **locally** or be deployed to cloud hosting like **Render**, **Railway**, **Vercel**, etc.

---

## ⚙️ Running the WhatsApp Bot Locally

### 1. Navigate to the Bot Directory
```bash
cd whatsBot-main
```

### 2. Install Dependencies
```bash
npm install
```

### 3. Configure Environment Variables
Create .env:
```bash
cp .env.example .env
```
Update the values:
```bash
PORT=3000
VERIFY_TOKEN=your_webhook_verify_token

WHATSAPP_TOKEN=your_meta_whatsapp_token
WHATSAPP_PHONE_ID=your_whatsapp_phone_number_id

LARAVEL_API_BASE=http://127.0.0.1:8000
LARAVEL_API_TOKEN=your_laravel_api_token
```

### 2. Start the Bot
```bash
npm start
```
### Optional: Expose Local Bot to WhatsApp (Ngrok)
```bash
ngrok http 3000
```
Copy the https://xxxx.ngrok.io URL

Use it as Webhook URL in Meta

⚠️ Without this, WhatsApp won’t be able to reach your bot during local testing.



## Deploying the Bot to Production (Render / Cloud)

You can deploy this bot to Render, Railway, Vercel, or any Node.js hosting.
We recommend Render because it supports persistent background servers.

Steps:
1.Create a new Web Service
2.Connect your repo or upload the bot folder
3.Set runtime to Node.js
### 4.Set the Build Command:
```bash
npm install
```
### 5. Set the Start Command
```bash
npm start
```
### 6.Add all .env variables inside Render's Dashboard → Environment
After deployment, you'll get a public URL, for example:
```bash
https://your-bot.onrender.com
```
This URL will be used for the Meta webhook.

##Connecting the Bot to Meta WhatsApp Cloud API
Go to:

Meta Developer Dashboard → WhatsApp → Configuration

You’ll see two important settings:
### 1.Webhook URL
Set this to:
```bash
https://your-render-url.com/webhook
```
### 2.Verify Token
Use the same value as in your .env:
```bash
VERIFY_TOKEN=your_webhook_verify_token
```
Enable these webhook events:
messages
message_template_status_update
message_echoes

⚠️ Meta config can be tricky. Make sure Webhook URL is reachable and verify token matches exactly.

###Optional: Testing Locally with Ngrok
If you want to expose your bot to WhatsApp while running locally:
```bash
ngrok http 3000
```
Copy the https://xxxx.ngrok.io URL
Use it as your webhook URL in Meta.

###Summary
Laravel handles database, logic, and API processing

Bot forwards WhatsApp messages ↔ Laravel

Meta Cloud API connects WhatsApp to your bot

Bot can run locally or on Render

Production setups should use Render (recommended)




