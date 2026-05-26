from flask import Flask, request, jsonify
from flask_cors import CORS
import pandas as pd
import joblib

app = Flask(__name__)
CORS(app)

model = joblib.load("stroke_svm_model.pkl")

@app.route("/")
def home():
    return jsonify({
        "message": "Stroke Prediction API Aktif"
    })

@app.route("/predict", methods=["POST"])
def predict():
    try:
        data = request.get_json()

        input_data = pd.DataFrame([{
            "gender": data["gender"],
            "age": float(data["age"]),
            "hypertension": int(data["hypertension"]),
            "heart_disease": int(data["heart_disease"]),
            "ever_married": data["ever_married"],
            "work_type": data["work_type"],
            "Residence_type": data["Residence_type"],
            "avg_glucose_level": float(data["avg_glucose_level"]),
            "bmi": float(data["bmi"]),
            "smoking_status": data["smoking_status"]
        }])

        prediction = model.predict(input_data)[0]
        probability = model.predict_proba(input_data)[0]

        prob_tidak_stroke = round(probability[0] * 100, 2)
        prob_stroke = round(probability[1] * 100, 2)

        if int(prediction) == 1:
            prediksi_final = "Risiko Stroke Tinggi"
            confidence = prob_stroke
        else:
            prediksi_final = "Risiko Stroke Rendah"
            confidence = prob_tidak_stroke

        return jsonify({
            "success": True,
            "kode_prediksi": int(prediction),
            "prediksi_final": prediksi_final,
            "probabilitas_tidak_stroke": prob_tidak_stroke,
            "probabilitas_stroke": prob_stroke,
            "confidence": confidence
        })

    except Exception as e:
        return jsonify({
            "success": False,
            "message": str(e)
        })

if __name__ == "__main__":
    app.run(debug=True, port=5000)