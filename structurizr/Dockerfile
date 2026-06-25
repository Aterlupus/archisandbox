FROM python:3.12-slim@sha256:6c4dd321d176d61ea848dc8c73a4f7dbae8f70e0ee48bb411ea2f045b599fa8e

ENV PYTHONUNBUFFERED=1 \
    PYTHONDONTWRITEBYTECODE=1

WORKDIR /work

COPY requirements.txt ./
RUN pip install --no-cache-dir -r requirements.txt

# Source is mounted at runtime via the Makefile (-v $(PWD):/work),
# so generated output lands back on the host.
CMD ["python3", "scripts/generate_structurizr.py", "--help"]
