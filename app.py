from flask import Flask, render_template, request, redirect, url_for, flash
from flask_sqlalchemy import SQLAlchemy

app = Flask(__name__)
app.secret_key = "exampro_secret"
app.config['SQLALCHEMY_DATABASE_URI'] = 'sqlite:///database.db'
db = SQLAlchemy(app)

class Student(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    name = db.Column(db.String(100))
    token = db.Column(db.String(100), unique=True)

@app.route('/', methods=['GET','POST'])
def login():
    if request.method == 'POST':
        token = request.form.get('token')
        student = Student.query.filter_by(token=token).first()
        if student:
            return redirect(url_for('dashboard', name=student.name))
        flash("Invalid token!")
    return render_template('login.html')

@app.route('/dashboard/<name>')
def dashboard(name):
    return render_template('dashboard.html', name=name)

if __name__ == "__main__":
    with app.app_context():
        db.create_all()
    app.run(host='0.0.0.0', port=5000)
