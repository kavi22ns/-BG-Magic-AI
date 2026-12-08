from flask import Flask, request, send_file, jsonify
from rembg import remove, new_session
from io import BytesIO

app = Flask(__name__)

print("Loading high-quality AI model...", flush=True)
session = new_session("u2net")
print("HIGH QUALITY AI MODEL READY", flush=True)

@app.route("/health", methods=["GET"])
def health():
    return jsonify({"success": True, "model": "u2net", "ready": True})

@app.route("/remove", methods=["POST"])
def remove_background():
    try:
        if "image" not in request.files:
            return jsonify({"success": False, "message": "No image received"}), 400

        image = request.files["image"].read()
        if not image:
            return jsonify({"success": False, "message": "Empty image"}), 400

        result = remove(image, session=session, alpha_matting=False)

        return send_file(
            BytesIO(result),
            mimetype="image/png",
            download_name="bg-magic-result.png"
        )

    except Exception as e:
        print("AI ERROR:", str(e), flush=True)
        return jsonify({"success": False, "message": str(e)}), 500

if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5001, threaded=True)
