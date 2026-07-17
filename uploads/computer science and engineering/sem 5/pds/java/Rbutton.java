import javafx.application.Application;
import static javafx.application.Application.launch;
import javafx.scene.Scene;
import javafx.scene.control.Button;
import javafx.scene.control.RadioButton;
import javafx.scene.control.ToggleGroup;
import javafx.scene.layout.Pane;
import javafx.scene.layout.VBox;
import javafx.scene.paint.Color;
import javafx.scene.text.Font;
import javafx.scene.text.Text;
import javafx.stage.Stage;

public class Rbutton extends Application {
    @Override
    public void start(Stage primaryStage) {
        // Create a Pane to hold the Text so it can move freely
        Pane textPane = new Pane();
        
        // Create a text message
        Text message = new Text(100, 50, "Hello, JavaFX!");  // Set initial position
        message.setFont(new Font(20));
        message.setFill(Color.BLACK);

        // Add text to the pane
        textPane.getChildren().add(message);

        // Buttons to move text
        Button btnLeft = new Button("Move Left");
        Button btnRight = new Button("Move Right");

        // Move actions
        btnLeft.setOnAction(e -> message.setX(message.getX() - 10));  // Moves left
        btnRight.setOnAction(e -> message.setX(message.getX() + 10)); // Moves right

        // Radio buttons for color
        RadioButton rbRed = new RadioButton("Red");
        RadioButton rbGreen = new RadioButton("Green");
        RadioButton rbBlue = new RadioButton("Blue");

        // Group radio buttons
        ToggleGroup colorGroup = new ToggleGroup();
        rbRed.setToggleGroup(colorGroup);
        rbGreen.setToggleGroup(colorGroup);
        rbBlue.setToggleGroup(colorGroup);

        // Color change actions
        rbRed.setOnAction(e -> message.setFill(Color.RED));
        rbGreen.setOnAction(e -> message.setFill(Color.GREEN));
        rbBlue.setOnAction(e -> message.setFill(Color.BLUE));

        // Layout
        VBox root = new VBox(10, textPane, btnLeft, btnRight, rbRed, rbGreen, rbBlue);
        root.setStyle("-fx-alignment: center; -fx-padding: 20;");

        // Scene and Stage
        Scene scene = new Scene(root, 400, 250);
        primaryStage.setTitle("Move & Change Color");
        primaryStage.setScene(scene);
        primaryStage.show();
    }

    public static void main(String[] args) {
        launch(args);
    }
}