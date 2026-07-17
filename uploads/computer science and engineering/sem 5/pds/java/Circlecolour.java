import javafx.application.Application;
import javafx.scene.Scene;
import javafx.scene.control.Button;
import javafx.scene.layout.VBox;
import javafx.scene.paint.Color;
import javafx.scene.shape.Circle;
import javafx.stage.Stage;

public class Circlecolour extends Application {
    @Override
    public void start(Stage primaryStage) {
        // Create a Circle (Initially Blue)
        Circle circle = new Circle(50, Color.BLUE);

        // Create a Button
        Button btn = new Button("Press Me");

        // Change color when button is pressed
        btn.setOnMousePressed(e -> circle.setFill(Color.RED));

        // Change back when button is released
        btn.setOnMouseReleased(e -> circle.setFill(Color.BLUE));

        // Layout using VBox (Simple Alignment)
        VBox root = new VBox(10, circle, btn);
        root.setAlignment(javafx.geometry.Pos.CENTER); // Center everything

        // Create Scene and Stage
        Scene scene = new Scene(root, 300, 250);
        primaryStage.setTitle("Circle Color Change");
        primaryStage.setScene(scene);
        primaryStage.show();
    }

    public static void main(String[] args) {
        launch(args);
    }
}