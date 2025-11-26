from flask import Flask, request, jsonify

app = Flask(__name__)

# Database in-memory (badilisha na database halisi kama SQLite)
mitihani = {
    "exam1token": {
        "name": "Examination 1",
        "pdf_url": "https://drive.google.com/uc?id=1wd2VxB56Wcf8tgEekpE7FI50p0hwwaKG"
    },
    "exam2token": {
        "name": "Examination 2",
        "pdf_url": "https://drive.google.com/uc?id=1vl6QL2BaIlVN1MupKSM0eqPnp8WuQCxL"
    }
}

@app.route('/api/get_exam', methods=['POST'])
def get_exam():
    data = request.get_json()
    token = data.get('token')
    if token in mitihani:
        return jsonify({
            "status": "success",
            "exam_name": mitihani[token]['name'],
            "pdf_url": mitihani[token]['pdf_url']
        })
    else:
        return jsonify({"status": "fail", "message": "Token sio halali"}), 401

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)

