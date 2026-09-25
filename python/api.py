from flask import Flask, jsonify

app = Flask(__name__)

@app.get("/test")
def test():
    return jsonify({
        "message": "Hello from Python!"
    })

if __name__ == "__main__":
    app.run(port=5000)
