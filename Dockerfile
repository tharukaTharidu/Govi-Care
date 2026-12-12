FROM python:3.12-slim

WORKDIR /app

ENV PYTHONUNBUFFERED=1 \
    TF_CPP_MIN_LOG_LEVEL=2

COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

COPY ai_api.py .
COPY models/ ./models/

EXPOSE 8000

CMD ["sh", "-c", "uvicorn ai_api:app --host 0.0.0.0 --port ${PORT:-8000}"]
